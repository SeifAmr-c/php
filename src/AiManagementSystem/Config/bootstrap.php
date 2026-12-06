<?php


// 1. Load Composer autoloader
require_once dirname(__DIR__, 3) . '/vendor/autoload.php';

use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\ORMSetup;
use Dotenv\Dotenv;

// 2. Load environment variables
$dotenv = Dotenv::createImmutable(dirname(__DIR__, 3));
$dotenv->load();

// 3. Configure Doctrine
$config = ORMSetup::createAttributeMetadataConfig(
    paths: [
        dirname(__DIR__) . '/Entities'
    ],
    isDevMode: true
);

$config->enableNativeLazyObjects(true);
// 4. Configure database connection
$connection = DriverManager::getConnection([
    'driver' => 'pdo_mysql',
    'host' => $_ENV['DB_HOST'],
    'port' => (int) $_ENV['DB_PORT'],
    'dbname' => $_ENV['DB_NAME'],
    'user' => $_ENV['DB_USER'],
    'password' => $_ENV['DB_PASS'],
    'charset' => 'utf8mb4'
], $config);

// 5. Create EntityManager
$entityManager = new EntityManager($connection, $config);

// 6. Return EntityManager
return $entityManager;
