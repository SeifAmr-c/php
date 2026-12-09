<?php
use AiManagementSystem\Entities\Department;
use AiManagementSystem\Entities\Employee;

$entityManager = require __DIR__ . '/Config/bootstrap.php';

$employee = new Employee();
$department = $entityManager->find(Department::class,1);

$employee->setFirstName('omar');
$employee->setLastName('khaled');
$employee->setEmail('omarkhaled@gmail.com');
$employee->setDepartment($department);

$entityManager->persist($employee);
$entityManager->flush();
