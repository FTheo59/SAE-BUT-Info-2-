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

    /**
     * @return mixed
     */
    public function getControle()
    {
        return $this->controle;
    }

    /**
     * @param mixed $controle
     */
    public function setControle($controle)
    {
        $this->controle = $controle;
    }

    /**
     * @return mixed
     */
    public function getCours()
    {
        return $this->cours;
    }

    /**
     * @param mixed $cours
     */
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

    /**
     * @param mixed $lname
     */
    public function setLname($lname)
    {
        $this->lname = $lname;
    }


    public function getFname()
    {
        return $this->fname;
    }

    /**
     * @param mixed $fname
     */
    public function setFname($fname)
    {
        $this->fname = $fname;
    }


    public function getDatestart()
    {
        return $this->datestart;
    }

    /**
     * @param mixed $datestart
     */
    public function setDatestart($datestart)
    {
        $this->datestart = $datestart;
    }


    public function getDateend()
    {
        return $this->dateend;
    }

    /**
     * @param mixed $dateend
     */
    public function setDateend($dateend)
    {
        $this->dateend = $dateend;
    }


    public function getDatereturn()
    {
        return $this->datereturn;
    }

    /**
     * @param mixed $datereturn
     */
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