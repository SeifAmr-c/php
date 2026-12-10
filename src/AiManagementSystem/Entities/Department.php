<?php

namespace AiManagementSystem\Entities;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;


#[ORM\Entity] 
#[ORM\Table(name:'departments')] 

class Department{

#[ORM\Id] 
#[ORM\GeneratedValue] 
#[ORM\Column] 
private ?int $id = null;

#[ORM\Column(length:255)]
private string $name;

#[ORM\OneToMany(
    mappedBy:'department',
    targetEntity:Employee::class)]
private Collection $employees;

public function __construct()
{
    $this->employees = new ArrayCollection();
}
public function setName(string $name){
    $this->name = $name;
}

public function getName(): string{
    return $this->name;
}
public function getId(): ?int{
    return $this->id;
}
public function getEmployees():Collection{
    return $this->employees;
}
}