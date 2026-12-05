<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

function out(int $code, array $data): void {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
function field(string $k): string {
    $v = $_POST[$k] ?? '';
    return is_string($v) ? trim($v) : '';
}
function clip(string $s, int $n): string {
    return function_exists('mb_substr') ? mb_substr($s, 0, $n) : substr($s, 0, $n);
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    out(405, ['success' => false, 'error' => 'method']);
}

if (field('botcheck') !== '') {
    out(200, ['success' => true]);
}

$name    = clip(field('name'), 120);
$email   = clip(field('email'), 160);
$phone   = clip(field('phone'), 40);
$topic   = clip(field('topic'), 120);
$message = clip(field('message'), 4000);

if ($name === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    out(422, ['success' => false, 'error' => 'invalid']);
}
foreach ([$name, $email, $topic] as $v) {
    if (preg_match('/[\r\n]/', $v)) {
        out(422, ['success' => false, 'error' => 'invalid']);
    }
}

$ip  = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
$dir = sys_get_temp_dir() . '/reviv-mail';
if (!is_dir($dir)) {
    @mkdir($dir, 0700, true);
}
$file = $dir . '/' . hash('sha256', $ip) . '.json';
$now  = time();
$hits = [];
if (is_file($file)) {
    $raw = @file_get_contents($file);
    $tmp = json_decode((string) $raw, true);
    if (is_array($tmp)) {
        $hits = $tmp;
    }
}
$recent = [];
foreach ($hits as $t) {
    if (is_int($t) && $t > $now - 3600) {
        $recent[] = $t;
    }
}
if (count($recent) >= 5) {
    out(429, ['success' => false, 'error' => 'rate']);
}
$recent[] = $now;
@file_put_contents($file, json_encode($recent), LOCK_EX);

$to      = 'support@revivsoft.com';
$from    = 'no-reply@revivsoft.com';
$subject = 'Reviv site: ' . ($topic !== '' ? $topic : 'new message');
if (function_exists('mb_encode_mimeheader')) {
    $subject = mb_encode_mimeheader($subject, 'UTF-8', 'B');
}

$lines = [
    'New message from the website',
    '',
    'Name: ' . $name,
    'Email: ' . $email,
    'Phone: ' . ($phone !== '' ? $phone : '-'),
    'Topic: ' . ($topic !== '' ? $topic : '-'),
    '',
    $message,
    '',
    '---',
    'Sent: ' . gmdate('Y-m-d H:i:s') . ' UTC',
    'IP: ' . $ip,
    'Page: ' . (($_SERVER['HTTP_REFERER'] ?? '') !== '' ? $_SERVER['HTTP_REFERER'] : '-'),
];
$body = implode("\n", $lines);

$replyName = $name;
if (function_exists('mb_encode_mimeheader')) {
    $replyName = mb_encode_mimeheader($replyName, 'UTF-8', 'B');
}

$headers = implode("\r\n", [
    'From: Reviv website <' . $from . '>',
    'Reply-To: ' . $replyName . ' <' . $email . '>',
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
    'X-Mailer: revivsoft-site',
]);

$ok = @mail($to, $subject, $body, $headers, '-f' . $from);
if (!$ok) {
    out(500, ['success' => false, 'error' => 'send']);
}
out(200, ['success' => true]);
