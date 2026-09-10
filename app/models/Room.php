<?php

class Room
{
    private $id;
    private $nom;
    private $capacite;
    private $type;
    private $status;

    public function __construct($id = null, $nom = "", $capacite = 0, $type = "", $status = "disponible")
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->capacite = $capacite;
        $this->type = $type;
        $this->status = $status;
    }

    public function getId() { return $this->id; }
    public function getNom() { return $this->nom; }
    public function getCapacite() { return $this->capacite; }
    public function getType() { return $this->type; }
    public function getStatus() { return $this->status; }

    public function setNom($nom) { $this->nom = $nom; }
    public function setCapacite($capacite) { $this->capacite = $capacite; }
    public function setType($type) { $this->type = $type; }
    public function setStatus($status) { $this->status = $status; }
}