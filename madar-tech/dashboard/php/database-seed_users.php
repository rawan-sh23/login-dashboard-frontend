<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/api-common.php';

function prompt_account(string $roleLabel): array
{
    $email = trim((string) readline($roleLabel . ' email: '));
    if (strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new InvalidArgumentException('Enter a valid email address (maximum 190 characters).');
    }

    $password = (string) readline($roleLabel . ' password (12-72 bytes): ');
    if (!valid_password($password)) {
        throw new InvalidArgumentException('Password must contain at least 12 characters and no more than 72 bytes.');
    }

    $confirmation = (string) readline('Confirm ' . $roleLabel . ' password: ');
    if (!hash_equals($password, $confirmation)) {
        throw new InvalidArgumentException('Passwords do not match.');
    }

    return ['email' => $email, 'password' => $password];
}

try {
    $manager = prompt_account('Manager');
    $editor = prompt_account('Editor');
    if (strcasecmp($manager['email'], $editor['email']) === 0) {
        throw new InvalidArgumentException('Manager and editor must use different email addresses.');
    }

    $connection = database_connection();
    $connection->beginTransaction();
    $statement = $connection->prepare(
        'INSERT INTO users (email, password_hash, role, status)
         VALUES (:email, :password_hash, :role, \'active\')'
    );
    foreach ([
        ['account' => $manager, 'role' => 'manager'],
        ['account' => $editor, 'role' => 'editor'],
    ] as $seed) {
        $statement->execute([
            'email' => $seed['account']['email'],
            'password_hash' => password_hash($seed['account']['password'], PASSWORD_DEFAULT),
            'role' => $seed['role'],
        ]);
    }
    $connection->commit();
} catch (InvalidArgumentException $error) {
    if (isset($connection) && $connection instanceof PDO && $connection->inTransaction()) {
        $connection->rollBack();
    }
    fwrite(STDERR, $error->getMessage() . PHP_EOL);
    exit(1);
} catch (PDOException $error) {
    if (isset($connection) && $connection instanceof PDO && $connection->inTransaction()) {
        $connection->rollBack();
    }
    if ($error->getCode() === '23000') {
        fwrite(STDERR, "One of these email addresses already has an account; no accounts were added.\n");
        exit(1);
    }
    error_log('Madar Tech user seed error: ' . $error->getMessage());
    fwrite(STDERR, "Could not seed the users. Check the database setup.\n");
    exit(1);
}

fwrite(STDOUT, "Active manager and editor accounts created.\n");
