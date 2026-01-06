<?php

class Absence
{
    public $lname;
    public $fname;
    public $datestart;
    public $dateend;
    public $datereturn;
    public $approved;
    public $blocked;
    public $idProof;
    public $matiere;
    public $cours;
    public $controle;
    public $commentaire;
    public $months = [1 => 'janvier', 2 => 'février', 3 => 'mars', 4 => 'avril', 5 => 'mai', 6 => 'juin', 7 => 'juillet', 8 => 'août', 9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'décembre'];




    public function __construct($lname, $fname, $datestart, $dateend, $datereturn, $idProof, $Matiere, $cours, $controle)
    {
        $this->lname = $lname;
        $this->fname = $fname;
        $this->datestart = $datestart;
        $this->dateend = $dateend;
        $this->datereturn = $datereturn;
        $this->idProof = $idProof;
        $this->approved  = false;
        $this->blocked = false;
        $this->matiere = $Matiere;
        $this->cours = $cours;
        $this->controle = $controle;
    }






    public function setCommentaire($commentaire)
    {
        $this->commentaire = $commentaire;
    }

    public function getCommentaire(){
        return $this->commentaire;
    }

    public function getMatiere()
    {
        return $this->matiere;
    }


    public function setMatiere($matiere)
    {
        $this->matiere = $matiere;
    }

    public function getControle()
    {
        return $this->controle;
    }

    public function setControle($controle)
    {
        $this->controle = $controle;
    }

    public function getCours()
    {
        return $this->cours;
    }

    public function setCours($cours)
    {
        $this->cours = $cours;
    }

    public function setIdProof($idProof) {
        $this->idProof = $idProof;
    }
    public function getIdProof() {
        return $this->idProof;
    }

    public function getApproved()
    {
        return $this->approved;
    }

    public function setApproved($approved)
    {
        $this->approved = $approved;
    }
    public function getBlocked(): bool
    {
        return $this->blocked;
    }
    public function setBlocked(bool $blocked){
        $this->blocked = $blocked;
    }

    public function getLname()
    {
        return $this->lname;
    }

    public function setLname($lname)
    {
        $this->lname = $lname;
    }

    public function getFname()
    {
        return $this->fname;
    }

    public function setFname($fname)
    {
        $this->fname = $fname;
    }

    public function getDatestart()
    {
        $date = new DateTime($this->datestart);
        $day = $date->format('d');
        $month = $this->months[(int)$date->format('m')];
        $year = $date->format('Y');
        $hourMinute = $date->format('H\hi');

        return "$day $month $year $hourMinute";
    }

    public function setDatestart($datestart)
    {
        $this->datestart = $datestart;
    }

    public function getDateend()
    {
        $date = new DateTime($this->dateend);
        $day = $date->format('d');
        $month = $this->months[(int)$date->format('m')];
        $year = $date->format('Y');
        $hourMinute = $date->format('H\hi');

        return "$day $month $year $hourMinute";
    }

    public function setDateend($dateend)
    {
        $this->dateend = $dateend;
    }


    public function getDatereturn()
    {
        if (empty($this->datereturn)) {
            return "Non défini"; // Or simply return null;
        }

        try {
            $date = new DateTime($this->datereturn);
            $day = $date->format('d');

            // Check if month index exists to avoid offset errors
            $monthNum = (int)$date->format('m');
            $month = isset($this->months[$monthNum]) ? $this->months[$monthNum] : '';

            $year = $date->format('Y');
            $hourMinute = $date->format('H\hi');

            return "$day $month $year $hourMinute";
        } catch (Exception $e) {
            return "Erreur de date";
        }
    }

    public function setDatereturn($datereturn)
    {
        $this->datereturn = $datereturn;
    }

    public function __toString()
    {
        return $this->fname . " " . $this->lname . " - du "
            . $this->datestart . " au " . $this->dateend
            . " (retour prévu : " . $this->datereturn . ")";
    }

}