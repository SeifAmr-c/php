<?php

namespace App\Config;

require_once __DIR__ . '/../../vendor/autoload.php';

$dotenv = \Dotenv\Dotenv::createImmutable(__DIR__ . '/../../');
$dotenv->load();

$host = $_ENV['DB_HOST'];
$dbname = $_ENV['DB_NAME'];
$username = $_ENV['DB_USERNAME'];
$password = $_ENV['DB_PASSWORD'];

$pdo = new \PDO(
    "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
    $username,
    $password
);

$pdo->setAttribute(
    \PDO::ATTR_ERRMODE,
    \PDO::ERRMODE_EXCEPTION
);

$pdo->setAttribute(
    \PDO::ATTR_DEFAULT_FETCH_MODE,
    \PDO::FETCH_ASSOC
);

return $pdo;