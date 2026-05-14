<?php

declare(strict_types=1);

$dsn = 'mysql:host=localhost;dbname=mikhmon;charset=utf8mb4';
$dbUser = 'root';
$dbPass = '';

$pdo = new PDO($dsn, $dbUser, $dbPass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
