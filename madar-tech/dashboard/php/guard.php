<?php
declare(strict_types=1);

require_once __DIR__ . '/api-common.php';

function require_dashboard_page(bool $managerOnly = false): array
{
    header('Cache-Control: no-store, private');

    $user = active_session_user();
    if ($user === null) {
        restore_remembered_session();
        $user = active_session_user();
    }

    if ($user === null) {
        header('Location: ../authentication/login.html', true, 302);
        exit;
    }

    if ($managerOnly && $user['role'] !== 'manager') {
        header('Location: index.php', true, 302);
        exit;
    }

    return $user;
}
