<?php

class Matiere
{

    private $idmatiere;
    private $nommatiere;

    public function  __construct($nommatiere)
    {
        $this->nommatiere = $nommatiere;
    }

    public function getIdmatiere()
    {
        return $this->idmatiere;
    }

    public function setIdmatiere($idmatiere)
    {
        $this->idmatiere = $idmatiere;
    }

    public function getNommatiere()
    {
        return $this->nommatiere;
    }

    public function setNommatiere($nommatiere)
    {
        $this->nommatiere = $nommatiere;
    }



}