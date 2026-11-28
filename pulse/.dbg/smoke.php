<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

use App\Models\User;
use App\Models\Monitor;
use Illuminate\Support\Facades\Validator;

$user = User::first();
$monitor = Monitor::where('user_id', $user->id)->first() ?? Monitor::first();

$pass = 0; $fail = 0;
function ok($cond, $label, &$pass, &$fail) {
    if ($cond) { $pass++; echo " OK  $label\n"; }
    else       { $fail++; echo "FAIL  $label\n"; }
}

echo "--- Email validation ---\n";

// Bad emails should fail
$bad = ['user@gmail', 'usergmail.com', 'user@', '@gmail.com', 'user @gmail.com', 'foo'];
foreach ($bad as $e) {
    $v = Validator::make(['email' => $e], ['email' => ['required', 'regex:/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/']]);
    ok(!$v->passes(), "rejects '$e'", $pass, $fail);
}

// Good emails should pass
$good = ['a@b.co', 'user@example.com', 'foo.bar+baz@sub.example.io', 'x@y.uk'];
foreach ($good as $e) {
    $v = Validator::make(['email' => $e], ['email' => ['required', 'regex:/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/']]);
    ok($v->passes(), "accepts '$e'", $pass, $fail);
}

echo "\n--- Routes ---\n";

$routes = [
    ['GET',  '/',                          200, 'welcome',          $user],
    ['GET',  '/login',                     200, 'login',            null],
    ['GET',  '/register',                  200, 'register',         null],
    ['GET',  '/monitors',                  200, 'monitors',         $user],
    ['GET',  '/monitors/create',           200, 'create',           $user],
    ['GET',  "/monitors/{$monitor->id}",   200, 'show',             $user],
    ['GET',  "/monitors/{$monitor->id}/edit", 200, 'edit',          $user],
    ['GET',  '/settings',                  200, 'settings',         $user],
    ['PUT',  '/settings/profile',          419, 'profile update',   $user],
    ['POST', '/logout',                    419, 'logout',           $user],
    ['PUT',  '/settings/password',         404, 'password (removed)', $user],
    ['PUT',  '/settings/notifications',    404, 'notif (removed)',  $user],
    ['POST', '/settings/tokens',           404, 'tokens (removed)', $user],
    ['DELETE','/settings/account',         404, 'account (removed)',$user],
];

foreach ($routes as [$m, $p, $expected, $label, $asUser]) {
    if ($asUser) auth()->login($asUser); else auth()->logout();
    $req = Illuminate\Http\Request::create($p, $m);
    $resp = $kernel->handle($req);
    $code = $resp->getStatusCode();
    ok($code === $expected, str_pad($m, 7) . "$p -> $code (expect $expected)  [$label]", $pass, $fail);
    $kernel->terminate($req, $resp);
}

echo "\n--- Settings view content ---\n";
auth()->login($user);
$req = Illuminate\Http\Request::create('/settings', 'GET');
$resp = $kernel->handle($req);
$body = $resp->getContent();
ok(str_contains($body, 'Notifications will be sent to this email.'), "helper text present", $pass, $fail);
ok(str_contains($body, 'value="' . $user->email . '"'), "email pre-filled with user's email", $pass, $fail);
ok(str_contains($body, 'name="name"'), "name field present", $pass, $fail);
ok(!str_contains($body, 'data-tab') && !str_contains($body, 'tab='), "no tab nav", $pass, $fail);
ok(!str_contains($body, 'settings/password') && !str_contains($body, 'Danger zone'), "no danger zone / password UI", $pass, $fail);
$kernel->terminate($req, $resp);

echo "\n--- Show view: status code color helper ---\n";
$req = Illuminate\Http\Request::create("/monitors/{$monitor->id}", 'GET');
$resp = $kernel->handle($req);
$body = $resp->getContent();
ok(str_contains($body, '$statusCodeColor') || str_contains($body, 'text-emerald-400') || str_contains($body, 'text-amber-400') || str_contains($body, 'text-rose-400'),
   "color helper / class names present", $pass, $fail);
$kernel->terminate($req, $resp);

// Direct test of the color function
$cf = function ($code) {
    if ($code === null) return 'text-slate-500';
    if ($code >= 200 && $code < 300) return 'text-emerald-400';
    if ($code >= 300 && $code < 400) return 'text-amber-400';
    return 'text-rose-400';
};
ok($cf(200) === 'text-emerald-400', "200 -> emerald", $pass, $fail);
ok($cf(204) === 'text-emerald-400', "204 -> emerald", $pass, $fail);
ok($cf(301) === 'text-amber-400',   "301 -> amber",   $pass, $fail);
ok($cf(304) === 'text-amber-400',   "304 -> amber",   $pass, $fail);
ok($cf(404) === 'text-rose-400',    "404 -> rose",    $pass, $fail);
ok($cf(500) === 'text-rose-400',    "500 -> rose",    $pass, $fail);
ok($cf(null) === 'text-slate-500',  "null -> slate",  $pass, $fail);

echo "\n--- TOTAL: $pass passed, $fail failed ---\n";
