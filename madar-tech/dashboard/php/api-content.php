<?php
declare(strict_types=1);

require_once __DIR__ . '/api-common.php';
require_once __DIR__ . '/api-default-content.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    try {
        $statement = database_connection()->query('SELECT payload, updated_at FROM site_content WHERE id = 1');
        $row = $statement->fetch();
    } catch (PDOException $error) {
        report_database_error($error);
    }

    $content = $row ? json_decode($row['payload'], true) : default_site_content();
    if (!is_array($content)) {
        error_log('Madar Tech database error: invalid site_content JSON.');
        json_response(['error' => 'Stored site content is invalid.'], 500);
    }

    json_response([
        'content' => $content,
        'initialized' => (bool) $row,
        'updatedAt' => $row['updated_at'] ?? null,
    ]);
}

if ($method === 'PUT') {
    require_admin();
    require_csrf_token();
    $body = request_json();
    if (!valid_site_content($body)) {
        json_response(['error' => 'Invalid site content.'], 422);
    }

    try {
        $payload = json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        $statement = database_connection()->prepare(
            'INSERT INTO site_content (id, payload) VALUES (1, :payload)
             ON DUPLICATE KEY UPDATE payload = VALUES(payload)'
        );
        $statement->execute(['payload' => $payload]);
    } catch (JsonException $error) {
        json_response(['error' => 'Site content could not be encoded.'], 422);
    } catch (PDOException $error) {
        report_database_error($error);
    }

    json_response(['saved' => true]);
}

header('Allow: GET, PUT');
json_response(['error' => 'Method not allowed.'], 405);

function valid_site_content(array $content): bool
{
    foreach (['heroTitle', 'heroDesc', 'aboutTitle', 'aboutDesc'] as $field) {
        if (!isset($content[$field]) || !is_string($content[$field]) || strlen($content[$field]) > 20000) {
            return false;
        }
    }

    $theme = $content['theme'] ?? null;
    if (!is_array($theme)) {
        return false;
    }
    foreach (['oxfordBlue', 'freshLime', 'graphite', 'paleSilver'] as $color) {
        if (!isset($theme[$color]) || !is_string($theme[$color]) || !preg_match('/^#[0-9a-fA-F]{6}$/', $theme[$color])) {
            return false;
        }
    }

    if (isset($content['siteSettings'])) {
        $settings = $content['siteSettings'];
        if (!is_array($settings)) {
            return false;
        }
        foreach (['siteName' => 120, 'location' => 250] as $field => $maxLength) {
            if (!isset($settings[$field]) || !is_string($settings[$field]) || trim($settings[$field]) === '' || strlen($settings[$field]) > $maxLength) {
                return false;
            }
        }
        $email = $settings['contactEmail'] ?? null;
        if (!is_string($email) || strlen($email) > 190 || ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL))) {
            return false;
        }
        $instagramUrl = $settings['instagramUrl'] ?? null;
        if (!is_string($instagramUrl) || strlen($instagramUrl) > 2048) {
            return false;
        }
        if ($instagramUrl !== '') {
            $scheme = parse_url($instagramUrl, PHP_URL_SCHEME);
            if (!filter_var($instagramUrl, FILTER_VALIDATE_URL) || !in_array($scheme, ['http', 'https'], true)) {
                return false;
            }
        }
        $whatsappNumber = $settings['whatsappNumber'] ?? null;
        if (!is_string($whatsappNumber) || !preg_match('/^[0-9]{8,20}$/', $whatsappNumber)) {
            return false;
        }
    }

    foreach (['services', 'programs'] as $list) {
        if (!isset($content[$list]) || !is_array($content[$list]) || !array_is_list($content[$list])) {
            return false;
        }
        foreach ($content[$list] as $item) {
            if (!is_array($item)) {
                return false;
            }
            foreach (['icon', 'title', 'description'] as $field) {
                if (!isset($item[$field]) || !is_string($item[$field]) || strlen($item[$field]) > 20000) {
                    return false;
                }
            }
        }
    }

    return true;
}
