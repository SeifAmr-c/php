<?php
use AiManagementSystem\Entities\Department;

$entityManager = require __DIR__ . '/Config/bootstrap.php';



//$department = new Department(); 
//$department->setName('Finance');
//$entityManager->persist($department); // add the department object for tracing 
//$entityManager->flush(); // making sure that the changes has made also in the database 
//$findDepartment =$entityManager->find(Department::class,1);


//if ($findDepartment !== null) {
    //echo $findDepartment->getName();
//} else {
    //echo "Department not found";
//}

$findDepartment = $entityManager->find(Department::class,1);
if($findDepartment !== null){
    $findDepartment->setName('Frontend Development');
    echo 'Department name has been updated';
}
else{
    echo 'department not found';
}
$entityManager->flush();
