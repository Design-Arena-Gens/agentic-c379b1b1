<?php
require_once __DIR__ . '/config.php';

$connection = @mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($connection) {
    mysqli_set_charset($connection, 'utf8mb4');
}

define('DB_CONNECTED', $connection !== false && $connection !== null);
