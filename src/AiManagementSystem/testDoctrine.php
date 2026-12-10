<?php

use AiManagementSystem\Entities\Client;
use AiManagementSystem\Entities\Project;

$entityManager = require __DIR__ . '/Config/bootstrap.php';

$project = new Project(); 

$client = $entityManager->find(Client::class,1);

$project->setClient($client);
$project->setDescription('the feature add a new ...');
$project->setStatus('unfinished');
$project->setName('feature');

$entityManager->persist($project);
$entityManager->flush();

$entityManager->clear();

$client = $entityManager->find(Client::class, 1);

foreach ($client->getProjects() as $project) {
    echo $project->getName() . '<br>';
}