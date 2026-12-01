<?php
declare(strict_types=1);

require_once __DIR__ . '/api-common.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    require_manager();
    try {
        $users = database_connection()->query(
            'SELECT id, email, role, status, created_at
             FROM users
             ORDER BY created_at DESC, id DESC'
        )->fetchAll();
    } catch (PDOException $error) {
        report_database_error($error);
    }

    json_response(['users' => $users]);
}

if ($method === 'POST') {
    require_manager();
    require_csrf_token();
    $body = request_json();
    $email = normalize_email($body['email'] ?? null);
    $password = $body['password'] ?? null;
    $role = $body['role'] ?? null;
    $status = $body['status'] ?? null;
    if (!$email || !valid_user_role($role) || !valid_user_status($status) || !valid_user_password($password)) {
        json_response(['error' => 'Provide a valid email, password of at least 12 characters, role, and status.'], 422);
    }

    try {
        $statement = database_connection()->prepare(
            'INSERT INTO users (email, password_hash, role, status)
             VALUES (:email, :password_hash, :role, :status)'
        );
        $statement->execute([
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role,
            'status' => $status,
        ]);
    } catch (PDOException $error) {
        if ($error->getCode() === '23000') {
            json_response(['error' => 'An account with that email already exists.'], 409);
        }
        report_database_error($error);
    }

    json_response(['created' => true], 201);
}

if ($method === 'PUT') {
    require_manager();
    require_csrf_token();
    $body = request_json();
    $id = filter_var($body['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $email = normalize_email($body['email'] ?? null);
    $role = $body['role'] ?? null;
    $status = $body['status'] ?? null;
    $password = $body['password'] ?? '';
    if (
        $id === false
        || !$email
        || !valid_user_role($role)
        || !valid_user_status($status)
        || !is_string($password)
        || ($password !== '' && !valid_user_password($password))
    ) {
        json_response(['error' => 'Invalid user details.'], 422);
    }

    $connection = database_connection();
    try {
        $connection->beginTransaction();
        $statement = $connection->prepare('SELECT role, status FROM users WHERE id = :id FOR UPDATE');
        $statement->execute(['id' => $id]);
        $existing = $statement->fetch();
        if (!$existing) {
            $connection->rollBack();
            json_response(['error' => 'User not found.'], 404);
        }

        if (
            $existing['role'] === 'manager'
            && $existing['status'] === 'active'
            && ($role !== 'manager' || $status !== 'active')
            && active_manager_count($connection, (int) $id) === 0
        ) {
            $connection->rollBack();
            json_response(['error' => 'At least one active manager must remain.'], 409);
        }

        $sql = 'UPDATE users SET email = :email, role = :role, status = :status';
        $parameters = ['email' => $email, 'role' => $role, 'status' => $status, 'id' => $id];
        if ($password !== '') {
            $sql .= ', password_hash = :password_hash';
            $parameters['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }
        $sql .= ' WHERE id = :id';
        $statement = $connection->prepare($sql);
        $statement->execute($parameters);

        if ($existing['status'] !== $status || $existing['role'] !== $role || $password !== '') {
            $statement = $connection->prepare('DELETE FROM remember_tokens WHERE user_id = :id');
            $statement->execute(['id' => $id]);
        }
        $connection->commit();
    } catch (PDOException $error) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        if ($error->getCode() === '23000') {
            json_response(['error' => 'An account with that email already exists.'], 409);
        }
        report_database_error($error);
    }

    json_response(['updated' => true]);
}

if ($method === 'DELETE') {
    require_manager();
    require_csrf_token();
    $body = request_json();
    $id = filter_var($body['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        json_response(['error' => 'Invalid user id.'], 422);
    }
    if ((int) $id === (int) $_SESSION['admin_user_id']) {
        json_response(['error' => 'You cannot delete your own account.'], 409);
    }

    $connection = database_connection();
    try {
        $connection->beginTransaction();
        $statement = $connection->prepare('SELECT role, status FROM users WHERE id = :id FOR UPDATE');
        $statement->execute(['id' => $id]);
        $user = $statement->fetch();
        if (!$user) {
            $connection->rollBack();
            json_response(['error' => 'User not found.'], 404);
        }
        if (
            $user['role'] === 'manager'
            && $user['status'] === 'active'
            && active_manager_count($connection, (int) $id) === 0
        ) {
            $connection->rollBack();
            json_response(['error' => 'At least one active manager must remain.'], 409);
        }

        $statement = $connection->prepare('DELETE FROM users WHERE id = :id');
        $statement->execute(['id' => $id]);
        $connection->commit();
    } catch (PDOException $error) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        report_database_error($error);
    }

    json_response(['deleted' => true]);
}

header('Allow: GET, POST, PUT, DELETE');
json_response(['error' => 'Method not allowed.'], 405);

function normalize_email(mixed $email): string|false
{
    if (!is_string($email)) {
        return false;
    }
    $email = trim($email);
    return strlen($email) <= 190 && filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : false;
}

function valid_user_password(mixed $password): bool
{
    return valid_password($password);
}

function valid_user_role(mixed $role): bool
{
    return in_array($role, ['manager', 'editor'], true);
}

function valid_user_status(mixed $status): bool
{
    return in_array($status, ['active', 'inactive'], true);
}

function active_manager_count(PDO $connection, int $exceptId): int
{
    $statement = $connection->prepare(
        "SELECT id FROM users
         WHERE role = 'manager' AND status = 'active' AND id != :id
         FOR UPDATE"
    );
    $statement->execute(['id' => $exceptId]);
    return count($statement->fetchAll(PDO::FETCH_COLUMN));
}
