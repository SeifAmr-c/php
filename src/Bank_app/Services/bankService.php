<?php
namespace App\Services;
use App\Interfaces\AccountRepoInterface;
use PDO;
use Throwable;

class BankService{
public function __construct(private AccountRepoInterface $accountRepoInterface,private PDO $pdo)
{
}
public function deposit(int $id, float $balance):bool{
    if($id <= 0 || $balance <= 0){
        return false; 
    }
    $account = $this->accountRepoInterface->findAnAccount($id); 
    if(!$account){
        return false; 
    }
    
    $newBalance = $account->getBalance()+$balance;
    $result = $this->accountRepoInterface->updateBalance($account->getId(),$newBalance);
    return $result;
}

public function  withdraw(int $id, float $amount):bool{
    if($id <= 0 || $amount <= 0)  {
        return false;
    }
    $account = $this->accountRepoInterface->findAnAccount($id); 
    if(!$account){
        return false; 
    }
    if($account->getBalance() < $amount){
        return false;     
    }
    $newBalance = $account->getBalance() - $amount;
    $Balance = $this->accountRepoInterface->updateBalance($account->getId(),$newBalance);
    return $Balance; 

}

public function transfer(int $senderID,int $ReceiverID,float $amount):bool{
    if($senderID === $ReceiverID || $amount <= 0 || $senderID <= 0 || $ReceiverID <=0){
        return false; 
    }

    try{

    $this->pdo->beginTransaction();

    $accountSender = $this->accountRepoInterface->findAnAccountForUpdate($senderID);
    $accountReceiver = $this->accountRepoInterface->findAnAccountForUpdate($ReceiverID);

    if(!$accountSender || !$accountReceiver){
        $this->pdo->rollBack();
        return false; 
    }

    if($accountSender->getBalance() < $amount){
        $this->pdo->rollBack();
        return false;
    }

    $amountSender = $accountSender->getBalance() - $amount;
    $amountReceiver = $accountReceiver->getBalance() + $amount ;

    $updateBalanceForSender = $this->accountRepoInterface->updateBalance($accountSender->getId(),$amountSender);
    $updateBalanceForReceiver = $this->accountRepoInterface->updateBalance($accountReceiver->getId(),$amountReceiver);

    if(!$updateBalanceForSender || !$updateBalanceForReceiver){
        $this->pdo->rollBack();
        return false;
    }

    $this->pdo->commit();
    return true;

        
    }catch(Throwable $e){
    
    if($this->pdo->inTransaction()){
        $this->pdo->rollBack();
    }
    $e->getMessage();
    return false;
    }
}



}