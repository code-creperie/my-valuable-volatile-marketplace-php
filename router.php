<?php
// router.php

$uri = $_SERVER['REQUEST_URI'];
$path = parse_url($uri, PHP_URL_PATH);

// Handle API requests
if (strpos($path, '/api/') === 0) {
    require __DIR__ . '/api/index.php';
    return true;
}

// Handle static files from public directory
$publicPath = __DIR__ . '/public' . $path;

// Serve static files with correct content types
if ($path !== '/' && file_exists($publicPath) && is_file($publicPath)) {
    $extension = pathinfo($publicPath, PATHINFO_EXTENSION);
    
    $mimeTypes = [
        'css'  => 'text/css',
        'js'   => 'application/javascript',
        'html' => 'text/html',
        'png'  => 'image/png',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif'  => 'image/gif',
        'svg'  => 'image/svg+xml',
        'ico'  => 'image/x-icon',
        'json' => 'application/json',
    ];
    
    $contentType = $mimeTypes[$extension] ?? 'text/plain';
    header('Content-Type: ' . $contentType);
    readfile($publicPath);
    return true;
}

// Default to index.html
if ($path === '/' || !file_exists($publicPath)) {
    include __DIR__ . '/public/index.html';
    return true;
}

return false;