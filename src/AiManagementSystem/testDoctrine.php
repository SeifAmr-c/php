<?php
use AiManagementSystem\Entities\Department;
use AiManagementSystem\Entities\Employee;

$entityManager = require __DIR__ . '/Config/bootstrap.php';

$employee = $entityManager->find(Employee::class,1);

$departmentChange = $entityManager->find(Department::class,3);

if($employee === null){
    exit('Employee was not found');
};

if($departmentChange === null){
    exit('Department was not found');
};

$employee->setDepartment($departmentChange);

$entityManager->flush();