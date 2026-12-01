<?php
declare(strict_types=1);

function json_response(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function request_json(): array
{
    $length = (int) ($_SERVER['CONTENT_LENGTH'] ?? 0);
    if ($length > 524288) {
        json_response(['error' => 'Request body is too large.'], 413);
    }

    $raw = file_get_contents('php://input');
    if ($raw !== false && strlen($raw) > 524288) {
        json_response(['error' => 'Request body is too large.'], 413);
    }

    $body = json_decode($raw === false ? '' : $raw, true);
    if (!is_array($body) || array_is_list($body)) {
        json_response(['error' => 'A JSON object is required.'], 400);
    }

    return $body;
}

function valid_password(mixed $password): bool
{
    if (!is_string($password) || strlen($password) > 72) {
        return false;
    }

    $characterCount = preg_match_all('/./us', $password);
    return $characterCount !== false && $characterCount >= 12;
}

function database_connection(): PDO
{
    static $connection;
    if ($connection instanceof PDO) {
        return $connection;
    }

    $localConfigPath = __DIR__ . '/api-config.local.php';
    $localConfig = is_file($localConfigPath) ? require $localConfigPath : [];
    if (!is_array($localConfig)) {
        throw new RuntimeException('Database configuration must return an array.');
    }

    $host = $localConfig['host'] ?? (getenv('MADAR_DB_HOST') ?: '127.0.0.1');
    $port = (int) ($localConfig['port'] ?? (getenv('MADAR_DB_PORT') ?: 3306));
    $database = $localConfig['database'] ?? (getenv('MADAR_DB_NAME') ?: 'madar_tech');
    $username = $localConfig['username'] ?? (getenv('MADAR_DB_USER') ?: 'root');
    $password = $localConfig['password'] ?? (getenv('MADAR_DB_PASSWORD') ?: '');

    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $host, $port, $database);
    $connection = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $connection;
}

function start_admin_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function set_remember_cookie(string $value, int $expires): void
{
    setcookie('madar_remember', $value, [
        'expires' => $expires,
        'path' => '/',
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function clear_remember_cookie(): void
{
    set_remember_cookie('', time() - 3600);
    unset($_COOKIE['madar_remember']);
}

function remember_user(PDO $connection, int $userId): array
{
    $connection->exec('DELETE FROM remember_tokens WHERE expires_at <= UTC_TIMESTAMP()');
    $selector = bin2hex(random_bytes(16));
    $validator = bin2hex(random_bytes(32));
    $expires = time() + 30 * 24 * 60 * 60;
    $statement = $connection->prepare(
        'INSERT INTO remember_tokens (selector, user_id, token_hash, expires_at)
         VALUES (:selector, :user_id, :token_hash, :expires_at)'
    );
    $statement->execute([
        'selector' => $selector,
        'user_id' => $userId,
        'token_hash' => hash('sha256', $validator),
        'expires_at' => gmdate('Y-m-d H:i:s', $expires),
    ]);

    return ['value' => $selector . '.' . $validator, 'expires' => $expires];
}

function restore_remembered_session(): void
{
    if (isset($_SESSION['admin_user_id'])) {
        return;
    }

    $cookie = $_COOKIE['madar_remember'] ?? '';
    if (!is_string($cookie) || !preg_match('/^([a-f0-9]{32})\.([a-f0-9]{64})$/', $cookie, $matches)) {
        if ($cookie !== '') {
            clear_remember_cookie();
        }
        return;
    }

    try {
        $connection = database_connection();
        $statement = $connection->prepare(
            'SELECT rt.user_id, rt.token_hash, u.role, u.status
             FROM remember_tokens rt
             JOIN users u ON u.id = rt.user_id
             WHERE rt.selector = :selector AND rt.expires_at > UTC_TIMESTAMP()
             LIMIT 1'
        );
        $statement->execute(['selector' => $matches[1]]);
        $remembered = $statement->fetch();
    } catch (PDOException $error) {
        report_database_error($error);
    }

    if (
        !$remembered
        || $remembered['status'] !== 'active'
        || !hash_equals($remembered['token_hash'], hash('sha256', $matches[2]))
    ) {
        $delete = $connection->prepare('DELETE FROM remember_tokens WHERE selector = :selector');
        $delete->execute(['selector' => $matches[1]]);
        clear_remember_cookie();
        return;
    }

    session_regenerate_id(true);
    $_SESSION['admin_user_id'] = (int) $remembered['user_id'];
    $_SESSION['admin_role'] = $remembered['role'];
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function active_session_user(): ?array
{
    start_admin_session();
    if (!isset($_SESSION['admin_user_id'])) {
        return null;
    }

    try {
        $statement = database_connection()->prepare(
            'SELECT email, role, status FROM users WHERE id = :id LIMIT 1'
        );
        $statement->execute(['id' => $_SESSION['admin_user_id']]);
        $user = $statement->fetch();
    } catch (PDOException $error) {
        report_database_error($error);
    }

    if (!$user || $user['status'] !== 'active') {
        unset($_SESSION['admin_user_id'], $_SESSION['admin_role'], $_SESSION['csrf_token']);
        return null;
    }

    $_SESSION['admin_role'] = $user['role'];
    return $user;
}

function require_admin(): void
{
    if (active_session_user() === null) {
        json_response(['error' => 'Authentication required.'], 401);
    }
}

function require_manager(): void
{
    require_admin();
    if ($_SESSION['admin_role'] !== 'manager') {
        json_response(['error' => 'Manager access required.'], 403);
    }
}

function require_csrf_token(): void
{
    $provided = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    $expected = $_SESSION['csrf_token'] ?? '';
    if (!is_string($provided) || !is_string($expected) || $expected === '' || !hash_equals($expected, $provided)) {
        json_response(['error' => 'Invalid security token.'], 403);
    }
}

function report_database_error(PDOException $error): void
{
    error_log('Madar Tech database error: ' . $error->getMessage());
    if (is_api_request()) {
        json_response(['error' => 'Database unavailable. Check the server configuration.'], 500);
    }

    render_error_page(500);
}

function is_api_request(): bool
{
    $path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
    return preg_match('#(?:^|/)api-[^/]+\.php$#', $path) === 1;
}

function render_error_page(int $statusCode): void
{
    http_response_code($statusCode);
    header('Cache-Control: no-store');
    $_GET['status'] = (string) $statusCode;
    require __DIR__ . '/error.php';
    exit;
}

if (PHP_SAPI !== 'cli') {
    set_exception_handler(static function (Throwable $error): void {
        error_log('Madar Tech request error: ' . $error->getMessage());
        if (is_api_request()) {
            json_response(['error' => 'Unexpected server error.'], 500);
        }

        render_error_page(500);
    });
}
