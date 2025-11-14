<?php


class Historique
{
    private $nomFichier;
    private $idHistorique;
    private $dateHistorique;
    private $lnameFichier;
    private $fnameFichier;

    public function __construct($nomFichier, $lname, $fname, $dateHistorique, $idHistorique)
    {
        $this->nomFichier = $nomFichier;
        $this->lnameFichier = $lname;
        $this->fnameFichier = $fname;
        $this->dateHistorique = $dateHistorique;
        $this->idHistorique = $idHistorique;
    }

    public function getNomFichier() { return $this->nomFichier; }
    public function setNomFichier($nomFichier) { $this->nomFichier = $nomFichier; }

    public function getIdHistorique() { return $this->idHistorique; }
    public function setIdHistorique($idHistorique) { $this->idHistorique = $idHistorique; }

    public function getDateHistorique() { return $this->dateHistorique; }
    public function setDateHistorique($dateHistorique) { $this->dateHistorique = $dateHistorique; }

    public function getLnameFichier() { return $this->lnameFichier; }
    public function setLnameFichier($lnameFichier) { $this->lnameFichier = $lnameFichier; }

    public function getFnameFichier() { return $this->fnameFichier; }
    public function setFnameFichier($fnameFichier) { $this->fnameFichier = $fnameFichier; }
}