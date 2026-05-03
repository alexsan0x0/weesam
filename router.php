<?php
/**
 * Router — serves frontend HTML pages and routes API calls to backend.
 * Usage: php -S localhost:8080 router.php
 */

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// 1. API requests → backend/api/
if (strpos($uri, '/api/') === 0) {
    $apiFile = __DIR__ . '/backend' . $uri;
    if (is_file($apiFile)) {
        chdir(dirname($apiFile));
        require $apiFile;
        return true;
    }
}

// 1.5 Uploaded files → backend/uploads/
if (strpos($uri, '/uploads/') === 0) {
    $uploadFile = __DIR__ . '/backend' . $uri;
    if (is_file($uploadFile)) {
        $ext = strtolower(pathinfo($uploadFile, PATHINFO_EXTENSION));
        $imgMimes = [
            'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png', 'gif' => 'image/gif',
            'webp' => 'image/webp', 'svg' => 'image/svg+xml',
        ];
        if (isset($imgMimes[$ext])) {
            header('Content-Type: ' . $imgMimes[$ext]);
            header('Cache-Control: public, max-age=86400');
            readfile($uploadFile);
            return true;
        }
    }
}

// 2. Static assets (css, js, data, images)
$frontendFile = __DIR__ . '/frontend' . $uri;
if (is_file($frontendFile)) {
    $ext = strtolower(pathinfo($frontendFile, PATHINFO_EXTENSION));
    $mimeTypes = [
        'html' => 'text/html',
        'css'  => 'text/css',
        'js'   => 'application/javascript',
        'json' => 'application/json',
        'png'  => 'image/png',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif'  => 'image/gif',
        'svg'  => 'image/svg+xml',
        'ico'  => 'image/x-icon',
        'woff' => 'font/woff',
        'woff2'=> 'font/woff2',
        'ttf'  => 'font/ttf',
    ];
    if (isset($mimeTypes[$ext])) {
        header('Content-Type: ' . $mimeTypes[$ext]);
    }
    readfile($frontendFile);
    return true;
}

// 3. Root → index.html
if ($uri === '/' || $uri === '') {
    header('Content-Type: text/html');
    readfile(__DIR__ . '/frontend/index.html');
    return true;
}

// 4. Page routes without extension (e.g. /map → map.html)
$htmlFile = __DIR__ . '/frontend' . $uri . '.html';
if (is_file($htmlFile)) {
    header('Content-Type: text/html');
    readfile($htmlFile);
    return true;
}

// 5. Not found
http_response_code(404);
echo '404 Not Found';
return true;
