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
        return $this->dateStart;
    }

    public function getDateEnd()
    {
        return $this->dateEnd;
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
        return $this->creationDate;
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
