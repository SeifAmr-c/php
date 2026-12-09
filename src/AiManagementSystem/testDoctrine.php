<?php
use AiManagementSystem\Entities\Department;
use AiManagementSystem\Entities\Employee;

$entityManager = require __DIR__ . '/Config/bootstrap.php';

$employee = $entityManager->find(Employee::class,1); // find an employee whose id is 1, found an employee object is returned. 

if($employee === null){
    exit('Employee was not found');
};



$department = $employee->getDepartment(); // the get department function return a department
echo $department->getId().'***'.$department->getName();