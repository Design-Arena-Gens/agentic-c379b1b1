<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const ADMIN_EMAIL = 'admin@aips.com';
const ADMIN_PASSWORD = 'aips123';

function admin_logged_in(): bool
{
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function require_admin(): void
{
    if (!admin_logged_in()) {
        header('Location: /admin/login.php');
        exit;
    }
}
