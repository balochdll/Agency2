<?php
/*
 * Vercel preview only. Vercel does not read .htaccess, so this file does the
 * same job as the Apache rules on the real host: it sends each address to the
 * right page in public_html/. On normal PHP hosting this file is not used.
 */
$root = dirname(__DIR__) . '/public_html';

$path = $_GET['__path'] ?? parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
unset($_GET['__path']);
$query = http_build_query($_GET);
$path = '/' . ltrim(rawurldecode((string) $path), '/');

// Make the page see the address the visitor typed, not this file.
$_SERVER['DOCUMENT_ROOT'] = $root;
$_SERVER['QUERY_STRING'] = $query;
$_SERVER['REQUEST_URI'] = $path . ($query !== '' ? '?' . $query : '');

function preview_stop(int $code, string $text): void
{
    http_response_code($code);
    header('Content-Type: text/plain; charset=utf-8');
    echo $text;
    exit;
}

if (str_contains($path, '..') || preg_match('#^/(includes|storage)(/|$)#', $path)) {
    preview_stop(403, 'Forbidden');
}

if ($path === '/home.php') {
    header('Location: /' . ($query !== '' ? '?' . $query : ''), true, 301);
    exit;
}

if ($path === '/') {
    $file = '/home.php';
} elseif ($path === '/send-lead.php') {
    $file = '/send-lead.php';
} elseif (is_file($root . rtrim($path, '/') . '/index.php')) {
    if (!str_ends_with($path, '/')) {
        header('Location: ' . $path . '/' . ($query !== '' ? '?' . $query : ''), true, 301);
        exit;
    }
    $file = $path . 'index.php';
} else {
    preview_stop(404, 'Not found');
}

chdir(dirname($root . $file));
require $root . $file;
