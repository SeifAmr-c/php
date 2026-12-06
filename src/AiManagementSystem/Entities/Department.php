<?php

namespace AiManagementSystem\Entities;

use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity] // tells the doctrian that this class is entity
#[ORM\Table(name:'departments')] // tells the doctrian that this class is entity

class Department{

#[ORM\Id] // identifying the primary key
#[ORM\GeneratedValue] // the id will be generated from the database
#[ORM\Column] // identifying the column
private ?int $id = null;

#[ORM\Column(length:255)]
private string $name;
public function setName(string $name){
    $this->name = $name;
}

public function getName(): string{
    return $this->name;
}
public function getId(): ?int{
    return $this->id;
}
}