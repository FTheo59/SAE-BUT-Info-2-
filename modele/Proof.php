<?php

class Proof
{
    private $idProof;
    private $dateStart;
    private $dateEnd;
    private $motif;
    private $fileProof;
    private $comment;
    private $creationDate;

    public $months = [1 => 'janvier', 2 => 'février', 3 => 'mars', 4 => 'avril', 5 => 'mai', 6 => 'juin', 7 => 'juillet', 8 => 'août', 9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'décembre'];


    public function __construct($idProof = null, $dateStart = null, $dateEnd = null, $motif = '', $fileProof = '', $comment = '', $creationDate = null)
    {
        $this->idProof = $idProof;
        $this->dateStart = $dateStart;
        $this->dateEnd = $dateEnd;
        $this->motif = $motif;
        $this->fileProof = $fileProof;
        $this->comment = $comment;
        $this->creationDate = $creationDate;
    }

    // --- Getters ---
    public function getIdProof()
    {
        return $this->idProof;
    }

    public function getDateStart()
    {
        $date = new DateTime($this->datestart);
        $day = $date->format('d');
        $month = $this->months[(int)$date->format('m')];
        $year = $date->format('Y');
        $hourMinute = $date->format('H\hi');

        return "$day $month $year $hourMinute";
    }

    public function getDateEnd()
    {
        $date = new DateTime($this->dateEnd);
        $day = $date->format('d');
        $month = $this->months[(int)$date->format('m')];
        $year = $date->format('Y');
        $hourMinute = $date->format('H\hi');

        return "$day $month $year $hourMinute";
    }

    public function getMotif()
    {
        return $this->motif;
    }

    public function getFileProof()
    {
        return $this->fileProof;
    }

    public function getComment()
    {
        return $this->comment;
    }

    public function getCreationDate()
    {
        $date = new DateTime($this->creationDate);
        $day = $date->format('d');
        $month = $this->months[(int)$date->format('m')];
        $year = $date->format('Y');
        $hourMinute = $date->format('H\hi');

        return "$day $month $year $hourMinute";
    }

    // --- Setters ---
    public function setIdProof($idProof)
    {
        $this->idProof = $idProof;
    }

    public function setDateStart($dateStart)
    {
        $this->dateStart = $dateStart;
    }

    public function setDateEnd($dateEnd)
    {
        $this->dateEnd = $dateEnd;
    }

    public function setMotif($motif)
    {
        $this->motif = $motif;
    }

    public function setFileProof($fileProof)
    {
        $this->fileProof = $fileProof;
    }

    public function setComment($comment)
    {
        $this->comment = $comment;
    }

    public function setCreationDate($creationDate)
    {
        $this->creationDate = $creationDate;
    }

    function verif($pdo)
    {
        $sql = "
        UPDATE ProofExamine
SET blocked = true,
    approved = false
FROM Proof
WHERE Proof.idProof = ProofExamine.idProof
  AND Proof.creationDate <= (NOW() - INTERVAL '48 hours')
  AND ProofExamine.blocked = false;
    ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
    }

}
