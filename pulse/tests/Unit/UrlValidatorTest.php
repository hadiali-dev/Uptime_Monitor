<?php

namespace Tests\Unit;

use App\Services\UrlValidator;
use Tests\TestCase;

class UrlValidatorTest extends TestCase
{
    private UrlValidator $validator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->validator = new UrlValidator();
    }

    public function test_localhost_is_blocked(): void
    {
        $result = $this->validator->validate('http://localhost/path');
        $this->assertFalse($result['valid']);
        $this->assertStringContainsString('not allowed', $result['error']);
    }

    public function test_localhost_with_ip_is_blocked(): void
    {
        $result = $this->validator->validate('http://127.0.0.1/path');
        $this->assertFalse($result['valid']);
        $this->assertStringContainsString('blocked IP', $result['error']);
    }

    public function test_169254169254_is_blocked(): void
    {
        $result = $this->validator->validate('http://169.254.169.254/latest/meta-data');
        $this->assertFalse($result['valid']);
        $this->assertStringContainsString('not allowed', $result['error']);
    }

    public function test_10_0_0_1_private_range_is_blocked(): void
    {
        $result = $this->validator->validate('http://10.0.0.1/path');
        $this->assertFalse($result['valid']);
        $this->assertStringContainsString('blocked IP', $result['error']);
    }

    public function test_172_16_0_1_private_range_is_blocked(): void
    {
        $result = $this->validator->validate('http://172.16.0.1/path');
        $this->assertFalse($result['valid']);
        $this->assertStringContainsString('blocked IP', $result['error']);
    }

    public function test_192_168_0_1_private_range_is_blocked(): void
    {
        $result = $this->validator->validate('http://192.168.0.1/path');
        $this->assertFalse($result['valid']);
        $this->assertStringContainsString('blocked IP', $result['error']);
    }

    public function test_169_254_link_local_is_blocked(): void
    {
        $result = $this->validator->validate('http://169.254.169.254/path');
        $this->assertFalse($result['valid']);
        $this->assertStringContainsString('not allowed', $result['error']);
    }

    public function test_only_http_and_https_allowed(): void
    {
        $result = $this->validator->validate('ftp://example.com/path');
        $this->assertFalse($result['valid']);
        $this->assertStringContainsString('HTTP and HTTPS', $result['error']);

        $result = $this->validator->validate('file:///etc/passwd');
        $this->assertFalse($result['valid']);
        $this->assertStringContainsString('HTTP and HTTPS', $result['error']);
    }

    public function test_invalid_url_returns_error(): void
    {
        $result = $this->validator->validate('not-a-url');
        $this->assertFalse($result['valid']);
        $this->assertStringContainsString('Invalid URL', $result['error']);
    }

    public function test_gcp_metadata_hostname_is_blocked(): void
    {
        $result = $this->validator->validate('http://metadata.google.internal/computeMetadata/v1/');
        $this->assertFalse($result['valid']);
        $this->assertStringContainsString('not allowed', $result['error']);
    }
}
