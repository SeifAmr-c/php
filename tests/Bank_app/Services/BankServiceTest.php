<?php
namespace Tests\Bank_app\Services;
use App\Interfaces\AccountRepoInterface;
use App\Services\BankService;
use App\Entities\Account;
use PDO;
use PHPUnit\Framework\TestCase;


class  BankServiceTest extends TestCase{


    private $accountRepoMock;
    private $pdoMock;
    private $bankService;

    protected function setUp(): void {
        $this->accountRepoMock = $this->createMock(AccountRepoInterface::class);
        $this->pdoMock = $this->createStub(pdo::class); 
        $this->bankService = new BankService($this->accountRepoMock,$this->pdoMock);
    }

    public function testDepositSuccessfully(){
        $account = new Account(1, 'Ahmed', 1000.00);

        $this->accountRepoMock
            ->expects($this->once())
            ->method('findAnAccount')
            ->with(1)
            ->willReturn($account);
        
        $this->accountRepoMock
            ->expects($this->once())
            ->method('updateBalance')
            ->with(1, 1500.00)
            ->willReturn(true);

    // Act: Call the actual BankService method
    $result = $this->bankService->deposit(1, 500.00);

    // Assert: Check the result
    $this->assertTrue($result);

    }
    public function testDepositUnsuccessfull(){
        $account = new Account(1, 'Ahmed', 1000.00);

        $this->accountRepoMock
            ->expects($this->once())
            ->method('findAnAccount')
            ->with(2)
            ->willReturn(null);


        $result = $this->bankService->deposit(2, 500);
        $this->assertFalse($result);

        
    }
    public function testWithdrawWithInsufficientBalance(){
        $account = new Account(1, 'Ahmed', 1000.00);

        $this->accountRepoMock
            ->expects($this->once())
            ->method('findAnAccount')
            ->with(1)
            ->willReturn($account);
        $this->accountRepoMock
            ->expects($this->never())
            ->method('updateBalance');


        $result = $this->bankService->withdraw(1, 1500);
        $this->assertFalse($result);

        
    }
    public function testWithdrawWithEnoughBalance(){
        $account = new Account(1, 'Ahmed', 1000.00);

        $this->accountRepoMock
            ->expects($this->once())
            ->method('findAnAccount')
            ->with(1)
            ->willReturn($account);
        $this->accountRepoMock
            ->expects($this->once())
            ->method('updateBalance')
            ->with(1,700)
            ->willReturn(true);


        $result = $this->bankService->withdraw(1,300);
        $this->assertTrue($result);

    }
}
