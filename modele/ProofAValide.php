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



    public function __construct($lname, $fname, $datestart, $dateend, $datereturn, $idProof)
    {
        $this->lname = $lname;
        $this->fname = $fname;
        $this->datestart = $datestart;
        $this->dateend = $dateend;
        $this->datereturn = $datereturn;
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
        return $this->datestart;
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
        return $this->dateend;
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