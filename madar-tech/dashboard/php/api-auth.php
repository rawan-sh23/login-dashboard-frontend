<?php
declare(strict_types=1);

require_once __DIR__ . '/api-common.php';

start_admin_session();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    $user = active_session_user();
    if ($user === null) {
        restore_remembered_session();
        $user = active_session_user();
    }

    json_response([
        'authenticated' => $user !== null,
        'role' => $user['role'] ?? null,
        'csrfToken' => $_SESSION['csrf_token'] ?? null,
    ]);
}

if ($method === 'POST') {
    $body = request_json();
    $email = $body['email'] ?? null;
    $password = $body['password'] ?? null;
    $remember = $body['rememberMe'] ?? false;
    if (
        !is_string($email)
        || !filter_var(trim($email), FILTER_VALIDATE_EMAIL)
        || strlen(trim($email)) > 190
        || !is_string($password)
        || $password === ''
        || !is_bool($remember)
    ) {
        json_response(['error' => 'A valid email, password, and remember preference are required.'], 422);
    }

    try {
        $connection = database_connection();
        $statement = $connection->prepare(
            'SELECT id, password_hash, role, status
             FROM users
             WHERE email = :email
             LIMIT 1'
        );
        $statement->execute(['email' => trim($email)]);
        $user = $statement->fetch();
    } catch (PDOException $error) {
        report_database_error($error);
    }

    if (!$user || $user['status'] !== 'active' || !password_verify($password, $user['password_hash'])) {
        json_response(['error' => 'Invalid email or password.'], 401);
    }

    session_regenerate_id(true);
    $_SESSION['admin_user_id'] = (int) $user['id'];
    $_SESSION['admin_role'] = $user['role'];
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    $rememberCookie = null;
    try {
        $connection->beginTransaction();
        $existingCookie = $_COOKIE['madar_remember'] ?? '';
        if (is_string($existingCookie) && preg_match('/^([a-f0-9]{32})\./', $existingCookie, $matches)) {
            $statement = $connection->prepare('DELETE FROM remember_tokens WHERE selector = :selector');
            $statement->execute(['selector' => $matches[1]]);
        }

        if ($remember) {
            $rememberCookie = remember_user($connection, (int) $user['id']);
        }
        $connection->commit();
    } catch (PDOException $error) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        report_database_error($error);
    }

    if ($rememberCookie !== null) {
        set_remember_cookie($rememberCookie['value'], $rememberCookie['expires']);
    } else {
        clear_remember_cookie();
    }

    json_response([
        'authenticated' => true,
        'role' => $user['role'],
        'csrfToken' => $_SESSION['csrf_token'],
    ]);
}

if ($method === 'DELETE') {
    require_admin();
    require_csrf_token();

    try {
        $connection = database_connection();
        $rememberCookie = $_COOKIE['madar_remember'] ?? '';
        if (is_string($rememberCookie) && preg_match('/^([a-f0-9]{32})\./', $rememberCookie, $matches)) {
            $statement = $connection->prepare('DELETE FROM remember_tokens WHERE selector = :selector');
            $statement->execute(['selector' => $matches[1]]);
        }
    } catch (PDOException $error) {
        report_database_error($error);
    }

    clear_remember_cookie();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => 'Lax',
        ]);
    }
    session_destroy();
    json_response(['authenticated' => false]);
}

header('Allow: GET, POST, DELETE');
json_response(['error' => 'Method not allowed.'], 405);
