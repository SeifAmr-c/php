<?php
namespace App\Services;
use App\Interfaces\AccountRepoInterface;

class BankService{
    
public function __construct(private AccountRepoInterface $accountRepoInterface)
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



}