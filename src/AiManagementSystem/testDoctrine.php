
<?php

$entityManager = require __DIR__ . '/Config/bootstrap.php';

$conn = $entityManager->getConnection();

$result = $conn->executeQuery('SELECT 1')->fetchOne();

if ($result == 1) {
    echo "Doctrine connected successfully!";
}
