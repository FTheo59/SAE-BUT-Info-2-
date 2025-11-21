<?php


class Historique
{
    private $nomFichier;
    private $idHistorique;
    private $dateHistorique;
    private $lnameFichier;
    private $fnameFichier;

    private $months = [1 => 'janvier', 2 => 'février', 3 => 'mars', 4 => 'avril', 5 => 'mai', 6 => 'juin', 7 => 'juillet', 8 => 'août', 9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'décembre'];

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

    public function getDateHistorique() {
        $date = new DateTime($this->dateHistorique);
        $day = $date->format('d');
        $month = $this->months[(int)$date->format('m')];
        $year = $date->format('Y');
        $hourMinute = $date->format('H\hi');

        return "$day $month $year $hourMinute "; }
    public function setDateHistorique($dateHistorique) { $this->dateHistorique = $dateHistorique; }

    public function getLnameFichier() { return $this->lnameFichier; }
    public function setLnameFichier($lnameFichier) { $this->lnameFichier = $lnameFichier; }

    public function getFnameFichier() { return $this->fnameFichier; }
    public function setFnameFichier($fnameFichier) { $this->fnameFichier = $fnameFichier; }
}