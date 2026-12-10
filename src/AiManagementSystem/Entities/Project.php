<?php
namespace AiManagementSystem\Entities;

use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name:'projects')]
class Project{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    
        private ?int $id = null;
    
    #[ORM\Column]
        private string $name;
    #[ORM\Column]
        private string $description;
    #[ORM\Column]
        private string $status;        
    #[ORM\ManyToOne]         
        #[ORM\JoinColumn(
            name: 'client_id',
            referencedColumnName:'id'
        )]
        private ?Client $client = null;    

    public function setClient(Client $client){
        $this->client = $client;
    }
    public function getClient() : ?Client {
        return $this->client;
    }

    public function setName(string $name){
        $this->name = $name;
    }
    public function setDescription(string $description){
        $this->description = $description;
    }

    public function setStatus(string $status){
        $this->status = $status;
    }

    public function getStatus(){
        return $this->status;
    }

    public function getId(){
        return $this->id;
    }

    public function getName(){ 
        return $this->name;
    }
    public function getDescription(){
        return $this->description;
    }
}