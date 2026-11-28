<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class UrlValidator
{
    // Blocked IP ranges
    private const BLOCKED_IPV4_RANGES = [
        '127.0.0.0/8',      // Loopback
        '10.0.0.0/8',       // Private
        '172.16.0.0/12',    // Private
        '192.168.0.0/16',   // Private
        '169.254.0.0/16',   // Link-local
    ];

    private const BLOCKED_IPV6_RANGES = [
        '::1/128',          // Loopback
        'fc00::/7',         // Unique local address
    ];

    private const BLOCKED_HOSTNAMES = [
        'localhost',
        'metadata.google.internal',  // GCP metadata
        '169.254.169.254',           // AWS/Azure metadata
    ];

    private int $connectTimeout = 5;

    private int $timeout = 10;

    private int $maxRedirects = 5;

    private int $maxResponseSize = 1048576; // 1MB

    /**
     * Validate a URL for SSRF vulnerabilities.
     * Returns an array with 'valid' (bool) and 'error' (string|null).
     */
    public function validate(string $url): array
    {
        // Only allow http and https
        $parsed = parse_url($url);
        if (! $parsed || ! isset($parsed['scheme'])) {
            return ['valid' => false, 'error' => 'Invalid URL: missing scheme'];
        }

        $scheme = strtolower($parsed['scheme']);
        if (! in_array($scheme, ['http', 'https'])) {
            return ['valid' => false, 'error' => 'Only HTTP and HTTPS schemes are allowed'];
        }

        if (! isset($parsed['host'])) {
            return ['valid' => false, 'error' => 'Invalid URL: missing host'];
        }

        $hostname = strtolower($parsed['host']);

        // Block known problematic hostnames
        if ($this->isBlockedHostname($hostname)) {
            return ['valid' => false, 'error' => 'This URL is not allowed'];
        }

        // Resolve the hostname to IP and check
        $ip = $this->resolveHostname($hostname);
        if ($ip === false) {
            return ['valid' => false, 'error' => 'Could not resolve hostname'];
        }

        // Check the resolved IP against blocked ranges
        if ($this->isBlockedIp($ip)) {
            return ['valid' => false, 'error' => 'URL resolves to a blocked IP address'];
        }

        return ['valid' => true, 'error' => null];
    }

    /**
     * Fetch a URL with SSRF protection.
     * Throws an exception if the URL is invalid or the response is blocked.
     */
    public function fetch(string $url): array
    {
        $validation = $this->validate($url);
        if (! $validation['valid']) {
            throw new \InvalidArgumentException($validation['error']);
        }

        $startTime = microtime(true);

        try {
            $response = Http::withHeaders([
                'User-Agent' => 'Pulse-Monitor/1.0',
            ])
                ->connectTimeout($this->connectTimeout)
                ->timeout($this->timeout)
                ->maxRedirects($this->maxRedirects)
                ->withOptions([
                    'allow_redirects' => function ($next) {
                        // Re-validate redirect URLs
                        return [
                            'onRedirect' => function ($request, $response, $url) {
                                $validation = $this->validate($url);
                                if (! $validation['valid']) {
                                    throw new \InvalidArgumentException('Redirect to blocked URL: '.$validation['error']);
                                }
                            },
                        ];
                    },
                ])
                ->get($url);

            $responseTimeMs = (int) ((microtime(true) - $startTime) * 1000);

            return [
                'status' => $response->successful() ? 'up' : 'down',
                'status_code' => $response->status(),
                'response_time_ms' => $responseTimeMs,
                'error_message' => $response->successful() ? null : 'HTTP '.$response->status(),
            ];
        } catch (\Throwable $e) {
            throw new \RuntimeException('Request failed: '.$e->getMessage());
        }
    }

    private function isBlockedHostname(string $hostname): bool
    {
        foreach (self::BLOCKED_HOSTNAMES as $blocked) {
            if ($hostname === $blocked || Str::endsWith($hostname, '.'.$blocked)) {
                return true;
            }
        }

        return false;
    }

    private function resolveHostname(string $hostname): string|false
    {
        // If it's already an IP address, return it directly
        if (filter_var($hostname, FILTER_VALIDATE_IP)) {
            return $hostname;
        }

        // Try IPv4 first
        $records = dns_get_record($hostname, DNS_A);
        if ($records !== false && ! empty($records)) {
            foreach ($records as $record) {
                if (isset($record['ip'])) {
                    return $record['ip'];
                }
            }
        }

        // Try IPv6
        $records = dns_get_record($hostname, DNS_AAAA);
        if ($records !== false && ! empty($records)) {
            foreach ($records as $record) {
                if (isset($record['ipv6'])) {
                    return $record['ipv6'];
                }
            }
        }

        return false;
    }

    private function isBlockedIp(string $ip): bool
    {
        // Check IPv4
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            foreach (self::BLOCKED_IPV4_RANGES as $range) {
                if ($this->ipInRange($ip, $range)) {
                    return true;
                }
            }
        }

        // Check IPv6
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
            foreach (self::BLOCKED_IPV6_RANGES as $range) {
                if ($this->ipv6InRange($ip, $range)) {
                    return true;
                }
            }
        }

        return false;
    }

    private function ipInRange(string $ip, string $range): bool
    {
        [$subnet, $bits] = explode('/', $range);
        $ip = ip2long($ip);
        $subnet = ip2long($subnet);
        $mask = -1 << (32 - $bits);

        return ($ip & $mask) === ($subnet & $mask);
    }

    private function ipv6InRange(string $ip, string $range): bool
    {
        // Simplified IPv6 range check
        [$subnet, $bits] = explode('/', $range);
        // Convert both to binary and compare
        $ipBinary = $this->ipToBinary($ip);
        $subnetBinary = $this->ipToBinary($subnet);

        return substr($ipBinary, 0, $bits) === substr($subnetBinary, 0, $bits);
    }

    private function ipToBinary(string $ip): string
    {
        $binary = '';
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
            $ip = inet_pton($ip);
            for ($i = 0; $i < strlen($ip); $i++) {
                $binary .= str_pad(decbin(ord($ip[$i])), 8, '0', STR_PAD_LEFT);
            }
        }

        return $binary;
    }
}
