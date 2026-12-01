<?php
declare(strict_types=1);

$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$requestPath = rawurldecode((string) parse_url($requestUri, PHP_URL_PATH));
if ($requestPath === '/') {
    header('Location: /madar.html', true, 302);
    return true;
}

$relativePath = ltrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $requestPath), DIRECTORY_SEPARATOR);
$projectRoot = realpath(dirname(__DIR__, 2));
$requestedFile = $projectRoot === false
    ? false
    : realpath($projectRoot . DIRECTORY_SEPARATOR . $relativePath);
$insideProject = $requestedFile !== false
    && $projectRoot !== false
    && str_starts_with(strtolower($requestedFile), strtolower($projectRoot . DIRECTORY_SEPARATOR));

if ($insideProject && is_dir($requestedFile)) {
    foreach (['index.php', 'index.html'] as $indexFile) {
        $directoryIndex = realpath($requestedFile . DIRECTORY_SEPARATOR . $indexFile);
        if ($directoryIndex !== false && is_file($directoryIndex)) {
            $requestedFile = $directoryIndex;
            break;
        }
    }
}

if ($insideProject && is_file($requestedFile)) {
    if ($requestedFile === realpath(__FILE__)) {
        http_response_code(404);
        $_GET['status'] = '404';
        require __DIR__ . '/error.php';
        return true;
    }

    if (strtolower(basename($requestedFile)) === 'api-config.local.php') {
        http_response_code(403);
        $_GET['status'] = '403';
        require __DIR__ . '/error.php';
        return true;
    }

    $extension = strtolower(pathinfo($requestedFile, PATHINFO_EXTENSION));
    if ($extension !== 'php') {
        return false;
    }

    $_SERVER['SCRIPT_FILENAME'] = $requestedFile;
    $_SERVER['SCRIPT_NAME'] = $requestPath;
    ob_start();
    try {
        require $requestedFile;
        ob_end_flush();
    } catch (Throwable $error) {
        ob_end_clean();
        error_log('Madar Tech request error: ' . $error->getMessage());
        http_response_code(500);
        if (preg_match('#(?:^|/)dashboard/php/api-[^/]+\.php$#', $requestPath) === 1) {
            header('Content-Type: application/json; charset=utf-8');
            header('Cache-Control: no-store');
            echo json_encode(['error' => 'Unexpected server error.'], JSON_UNESCAPED_UNICODE);
        } else {
            $_GET['status'] = '500';
            require __DIR__ . '/error.php';
        }
    }
    return true;
}

http_response_code(404);
$_GET['status'] = '404';
require __DIR__ . '/error.php';
return true;
