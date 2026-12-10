<?php
namespace AiManagementSystem\Entities;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
#[ORM\Entity]
#[ORM\Table(name:'clients')]
class Client{
#[ORM\Id]
#[ORM\GeneratedValue]
#[ORM\Column]
private ?int $id = null;

#[ORM\Column(length:255)]
private string $company_name;
#[ORM\Column(length:255)]
private string $email;

#[ORM\OneToMany(
    mappedBy:'client',
    targetEntity:Project::class)]
private Collection $projects;

public function __construct()
{
    $this->projects = new ArrayCollection();
}

public function setName(string $name){
    $this->company_name = $name;

}
public function setEmail(string $email){
    $this->email = $email;
}
public function getName(){
    return $this->company_name;
}
public function getEmail(){
    return $this->email;
}
public function getProjects():Collection{
    return $this->projects;
}

}
