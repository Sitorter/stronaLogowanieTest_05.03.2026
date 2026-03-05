<?php
// config.php

define('DB_HOST',     'bztzk4ajrsjrv0q71bt3-mysql.services.clever-cloud.com');
define('DB_NAME',     'bztzk4ajrsjrv0q71bt3');
define('DB_USER',     'uv8z1rsfrqnzhxn2');
define('DB_PASS',     'n8yUxwSjKOS4oseeJSDK');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die("Błąd połączenia z bazą: " . $e->getMessage());
}