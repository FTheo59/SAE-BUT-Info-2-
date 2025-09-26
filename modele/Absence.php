<?php

class Absence
{
    private $dateStart;
    private $dateEnd;
    private $idAbs;
    private $dateReturn;

    public function __construct($a)
    {
        $this->dateStart = $a;
        $this->dateEnd = $a;
        $this->idAbs = $a;
        $this->dateReturn = $a;
    }

    /**
     * @return mixed
     */
    public function getDateStart()
    {
        return $this->dateStart;
    }

    /**
     * @param mixed $dateStart
     */
    public function setDateStart($dateStart)
    {
        $this->dateStart = $dateStart;
    }

    /**
     * @return mixed
     */
    public function getDateEnd()
    {
        return $this->dateEnd;
    }

    /**
     * @param mixed $dateEnd
     */
    public function setDateEnd($dateEnd)
    {
        $this->dateEnd = $dateEnd;
    }

    /**
     * @return mixed
     */
    public function getIdAbs()
    {
        return $this->idAbs;
    }

    /**
     * @param mixed $idAbs
     */
    public function setIdAbs($idAbs)
    {
        $this->idAbs = $idAbs;
    }

    /**
     * @return mixed
     */
    public function getDateReturn()
    {
        return $this->dateReturn;
    }

    /**
     * @param mixed $dateReturn
     */
    public function setDateReturn($dateReturn)
    {
        $this->dateReturn = $dateReturn;
    }



}