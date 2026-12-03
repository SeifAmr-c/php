<?php

namespace Tests\Bank_app\Repositories;

use PDO;
use PHPUnit\Framework\TestCase;
use App\Entities\Account;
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
        $result  = $this->accountRepo->findAnAccount(1);

        $this->assertInstanceOf(Account::class, $result);
        
    }

    public function testAccountDoesNotExist(){
        $result  = $this->accountRepo->findAnAccount(100);

        $this->assertNull($result);
        
    }

    public function testFindAnAccountWithForUpdate(){
        $this->pdo->beginTransaction();
        try{
            $result  = $this->accountRepo->findAnAccount(1,true);
            $this->assertNotNull($result);
            $this->assertInstanceOf(Account::class, $result);

            
        }finally{

            if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }

        }
    }


    public function testRetreiveAllAccounts(){
        $result = $this->accountRepo->retreiveAllAccounts();
        $this->assertIsArray($result);
        foreach($result as $account){
                $this->assertInstanceOf(Account::class, $account);
        }

        $this->assertEquals(1, $result[0]->getId());
    }

    public function testCreateNewAccount(){
        $this->pdo->beginTransaction();

            try {
                $account = new Account(0,'Ahmed Omar Khal',100000);
                $creatingNewAccount = $this->accountRepo->createNewAccount($account);
                $this->assertTrue($creatingNewAccount);
                $id = (int) $this->pdo->lastInsertId();
                $result = $this->accountRepo->findAnAccount($id);
                $this->assertInstanceOf(Account::class,$result);
                $this->assertEquals('Ahmed Omar Khal', $result->getOwner());
                $this->assertEquals(100000, $result->getBalance());

            }finally{
                if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
                }
}

    }

    public function testUpdateBalance(){
        $this->pdo->beginTransaction();

            try {
                $updateBalance = $this->accountRepo->updateBalance(1,3000);
                $this->assertTrue($updateBalance);
                $account = $this->accountRepo->findAnAccount(1);
                $this->assertInstanceOf(Account::class,$account);
                $this->assertSame(3000.0, $account->getBalance());

            }finally{
                if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
                }
}

    }
    public function testUpdateBalanceFalse(){
        $this->pdo->beginTransaction();

            try {
                $updateBalance = $this->accountRepo->updateBalance(99,3000);
                $this->assertTrue($updateBalance);
                $account = $this->accountRepo->findAnAccount(99);
                $this->assertNull($account);
            }finally{
                if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
                }
}

    }

    public function testDeleteAccount(){

    $this->pdo->beginTransaction();

            try {
                $accountExists = $this->accountRepo->findAnAccount(1);
                $this->assertInstanceOf(Account::class,$accountExists);
                $account = $this->accountRepo->deleteAccount($accountExists->getId());
                $this->assertTrue($account);
                $accountAfterDeletetion = $this->accountRepo->findAnAccount($accountExists->getId());
                $this->assertNull($accountAfterDeletetion);
            }finally{
                if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
                }
}
    }

}