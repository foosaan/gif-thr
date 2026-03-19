<?php
// serve.php - Direct file server for flat deployment
// Bypasses Laravel completely for maximum compatibility

$path = isset($_GET['path']) ? $_GET['path'] : '';

// Security: block directory traversal
if (strpos($path, '..') !== false || strpos($path, "\0") !== false) {
    http_response_code(403);
    exit('Forbidden');
}

$basePath = __DIR__ . '/storage/app/public/';
$filePath = $basePath . $path;

// Verify the file exists and is within allowed directory
$realBase = realpath($basePath);
$realFile = realpath($filePath);

if (!$realFile || !$realBase || strpos($realFile, $realBase) !== 0 || !is_file($realFile)) {
    http_response_code(404);
    exit('File not found');
}

// Determine MIME type
$extension = strtolower(pathinfo($realFile, PATHINFO_EXTENSION));
$mimeTypes = [
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png' => 'image/png',
    'gif' => 'image/gif',
    'webp' => 'image/webp',
    'svg' => 'image/svg+xml',
    'mp4' => 'video/mp4',
    'mov' => 'video/quicktime',
    'webm' => 'video/webm',
    'pdf' => 'application/pdf',
    'ico' => 'image/x-icon',
];

$mimeType = isset($mimeTypes[$extension]) ? $mimeTypes[$extension] : 'application/octet-stream';

// Serve the file
header('Content-Type: ' . $mimeType);
header('Content-Length: ' . filesize($realFile));
header('Cache-Control: public, max-age=31536000');
header('Accept-Ranges: bytes');

readfile($realFile);
exit;
