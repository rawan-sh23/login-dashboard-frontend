<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/api-common.php';

$email = trim((string) readline('Manager email: '));
if (strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Enter a valid email address (maximum 190 characters).\n");
    exit(1);
}

$password = (string) readline('Manager password (12-72 bytes): ');
if (!valid_password($password)) {
    fwrite(STDERR, "Password must contain at least 12 characters and no more than 72 bytes.\n");
    exit(1);
}

try {
    $connection = database_connection();
    $statement = $connection->prepare(
        'INSERT INTO users (email, password_hash, role, status)
         VALUES (:email, :password_hash, \'manager\', \'active\')'
    );
    $statement->execute([
        'email' => $email,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
    ]);
} catch (PDOException $error) {
    if ($error->getCode() === '23000') {
        fwrite(STDERR, "That email already has an account.\n");
        exit(1);
    }
    error_log('Madar Tech manager setup error: ' . $error->getMessage());
    fwrite(STDERR, "Could not create the manager account. Check the database setup.\n");
    exit(1);
}

fwrite(STDOUT, "Manager account created.\n");
