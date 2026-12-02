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
        $this->pdoMock = $this->createMock(pdo::class); 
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

    public function testInsufficientBalanceForTranfer(){

    $sender = new Account(1, 'Ahmed', 1000.00);
    $receiver = new Account(2, 'Omar', 3000.00);
    $calledIds= [];

    $this->pdoMock
        ->expects($this->once())
        ->method('beginTransaction');

    $this->pdoMock
        ->expects($this->once())
        ->method('rollBack');

    $this->pdoMock
        ->expects($this->never())
        ->method('commit');

    $this->accountRepoMock
            ->expects($this->exactly(2)) // expecting this method will be called twice
            ->method('findAnAccountForUpdate')
            ->willReturnCallback(function (int $id) use ($sender, $receiver, &$calledIds) {

                    $calledIds[] = $id;

                    if ($id === 1) {
                        return $sender;
                    }

                    if ($id === 2) {
                        return $receiver;
                    }

                    return null;
                });

        $this->accountRepoMock
            ->expects($this->never()) // expecting this method will be called twice
            ->method('updateBalance');


        $result = $this->bankService->transfer(1, 2, 1500.00);

        $this->assertFalse($result);
        $this->assertSame([1, 2], $calledIds);

    }


    public function testSufficientBalanceForTranfer(){

    $sender = new Account(1, 'Ahmed', 7000.00);
    $receiver = new Account(2, 'Omar', 3000.00);
    $calledIds= [];
    $calledUpdates= [];


    $this->pdoMock
        ->expects($this->once())
        ->method('beginTransaction');

    $this->pdoMock
        ->expects($this->never())
        ->method('rollBack');

    $this->pdoMock
        ->expects($this->once())
        ->method('commit');

    $this->accountRepoMock
            ->expects($this->exactly(2)) // expecting this method will be called twice
            ->method('findAnAccountForUpdate')
            ->willReturnCallback(function (int $id) use ($sender, $receiver, &$calledIds) {

                    $calledIds[] = $id;

                    if ($id === 1) {
                        return $sender;
                    }

                    if ($id === 2) {
                        return $receiver;
                    }

                    return null;
                });

        $this->accountRepoMock
            ->expects($this->exactly(2)) // expecting this method will be called twice
            ->method('updateBalance')
            ->willReturnCallback(function (int $id , float $balance) use(&$calledUpdates){
                $calledUpdates[] = [$id,$balance];

                    if ($id === 1 && $balance == 5500){
                        return true;
                    }

                    if ($id === 2 && $balance == 4500) {
                        return true;
                    }

                    return false;
                });


        $result = $this->bankService->transfer(1, 2, 1500.00);

        $this->assertSame([1, 2], $calledIds);
        $this->assertSame([[1,5500.0],[2,4500.0]], $calledUpdates);
        $this->assertSame($sender->getBalance(),7000.0);
        $this->assertSame($receiver->getBalance(),3000.0);
        $this->assertTrue($result);
    }
}
