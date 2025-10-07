<?php

class Absence {
    public $lname;
    public $fname;
    public $datestart;
    public $dateend;
    public $datereturn;

    /**
     * @param $lname
     * @param $fname
     * @param $datestart
     * @param $dateend
     * @param $datereturn
     */
    public function __construct($lname, $fname, $datestart, $dateend, $datereturn)
    {
        $this->lname = $lname;
        $this->fname = $fname;
        $this->datestart = $datestart;
        $this->dateend = $dateend;
        $this->datereturn = $datereturn;
    }


    public function getDateStart()
    {
        return $this->dateStart;
    }


    public function getDateEnd()
    {
        return $this->dateEnd;
    }


    public function getIdAbs()
    {
        return $this->idAbs;
    }

    public function getDateReturn()
    {
        return $this->dateReturn;
    }



    public function getFname()
    {
        return $this->fname;
    }

    public function getLname()
    {
        return $this->lname;
    }



    public function __toString() {
        return $this->fname . " " . $this->lname . " - du "
            . $this->datestart . " au " . $this->dateend
            . " (retour prévu : " . $this->datereturn . ")";
    }

}