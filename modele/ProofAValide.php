<?php

class ProofAValide
{
    public $lname;
    public $fname;
    public $datestart;
    public $dateend;
    public $datereturn;
    public $idproof;
    public $approved;
    public $blocked;
    public $motif;
    public $months = [1 => 'janvier', 2 => 'février', 3 => 'mars', 4 => 'avril', 5 => 'mai', 6 => 'juin', 7 => 'juillet', 8 => 'août', 9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'décembre'];



    public function __construct($lname, $fname, $datestart, $dateend, $datereturn, $motif, $idProof)
    {
        $this->lname = $lname;
        $this->fname = $fname;
        $this->datestart = $datestart;
        $this->dateend = $dateend;
        $this->datereturn = $datereturn;
        $this->motif = $motif;
        $this->idproof = $idProof;
    }

    /**
     * @return mixed
     */
    public function getApproved()
    {
        return $this->approved;
    }

    /**
     * @param mixed $approved
     */
    public function setApproved($approved)
    {
        $this->approved = $approved;
    }

    /**
     * @return mixed
     */
    public function getBlocked()
    {
        return $this->blocked;
    }

    /**
     * @param mixed $blocked
     */
    public function setBlocked($blocked)
    {
        $this->blocked = $blocked;
    }



    /**
     * @return mixed
     */
    public function getIdproof()
    {
        return $this->idproof;
    }

    /**
     * @param mixed $idproof
     */
    public function setIdproof($idproof)
    {
        $this->idproof = $idproof;
    }



    /**
     * @return mixed
     */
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

    /**
     * @return mixed
     */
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

    /**
     * @return mixed
     */
    public function getDatestart()
    {
        $date = new DateTime($this->datestart);
        $day = $date->format('d');
        $month = $this->months[(int)$date->format('m')];
        $year = $date->format('Y');
        $hourMinute = $date->format('H\hi');

        return "$day $month $year $hourMinute";
    }

    /**
     * @param mixed $datestart
     */
    public function setDatestart($datestart)
    {
        $this->datestart = $datestart;
    }

    /**
     * @return mixed
     */
    public function getDateend()
    {
        $date = new DateTime($this->dateend);
        $day = $date->format('d');
        $month = $this->months[(int)$date->format('m')];
        $year = $date->format('Y');
        $hourMinute = $date->format('H\hi');

        return "$day $month $year $hourMinute";
    }

    /**
     * @param mixed $dateend
     */
    public function setDateend($dateend)
    {
        $this->dateend = $dateend;
    }

    /**
     * @return mixed
     */
    public function getDatereturn()
    {
        $date = new DateTime($this->datereturn);
        $day = $date->format('d');
        $month = $this->months[(int)$date->format('m')];
        $year = $date->format('Y');
        $hourMinute = $date->format('H\hi');

        return "$day $month $year $hourMinute";
    }

    /**
     * @param mixed $datereturn
     */
    public function setDatereturn($datereturn)
    {
        $this->datereturn = $datereturn;
    }

    /**
     * @return mixed
     */
    public function getMotif()
    {
        return $this->motif;
    }

    /**
     * @param mixed $motif
     */
    public function setMotif($motif)
    {
        $this->motif = $motif;
    }








    public function __toString()
    {
        return $this->fname . " " . $this->lname . " - du "
            . $this->datestart . " au " . $this->dateend
            . " (retour prévu : " . $this->datereturn . ")";
    }

}