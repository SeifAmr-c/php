<?php
namespace AiManagementSystem\Entities;
use Doctrine\ORM\Mapping as ORM;
#[ORM\Entity] // describing that this is entity 
#[ORM\Table(name: 'employees')] // adressing the table name

class Employee {

#[ORM\Id]
#[ORM\GeneratedValue]
#[ORM\Column]
private ?int $id = null;

#[ORM\Column(name: 'first_name', length: 255)]
private string $firstName;

#[ORM\Column(name: 'last_name', length: 255)]
private string $lastName;

#[ORM\Column(length: 255)]
private string $email;

#[ORM\ManyToOne]
    #[ORM\JoinColumn(
        name: 'department_id',
        referencedColumnName: 'id'
    )]
    private ?Department $department = null;

    public function setFirstName(string $firstName): void
    {
        $this->firstName = $firstName;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function setLastName(string $lastName): void
    {
        $this->lastName = $lastName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setDepartment(Department $department): void
    {
        $this->department = $department;
    }

    public function getDepartment(): ?Department
    {
        return $this->department;
    }
}