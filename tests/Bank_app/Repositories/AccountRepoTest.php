<?php

namespace Tests\Bank_app\Repositories;

use PDO;
use PHPUnit\Framework\TestCase;
use App\Repositories\AccountRepo;

class AccountRepoTest extends TestCase
{
    private PDO $pdo;
    private $accountRepo;
    public function testDatabaseConnection()
    {

            $pdo = require __DIR__ . '/../../../src/Bank_app/config/dbConnection.php';

            $this->assertInstanceOf(PDO::class, $pdo);

            $stmt = $pdo->query("SELECT 1");

            $this->assertEquals(1, $stmt->fetchColumn());


    }

    public function setUp(): void
    {
        $this->pdo = require __DIR__ . '/../../../src/Bank_app/config/dbConnection.php';

        $this->accountRepo = new AccountRepo($this->pdo);
    }

    public function testExistingAccount(){
        
        
    }
}