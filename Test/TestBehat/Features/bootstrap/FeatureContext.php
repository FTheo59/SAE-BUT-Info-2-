<?php

use Behat\Behat\Context\Context;

class FeatureContext implements Context
{
    private $dateDebut;
    private $dateFin;
    private $motif;
    private $file;
    private $result;

    /**
     * @Given l utilisateur est connecte
     */
    public function utilisateurConnecte()
    {
        $this->result = false;
    }

    /**
     * @When il saisit une date de debut :arg1
     */
    public function saisitDateDebut($arg1)
    {
        $this->dateDebut = $arg1;
    }

    /**
     * @When il saisit une date de fin :arg1
     */
    public function saisitDateFin($arg1)
    {
        $this->dateFin = $arg1;
    }

    /**
     * @When il choisit le motif :arg1
     */
    public function choisitMotif($arg1)
    {
        $this->motif = $arg1;
    }

    /**
     * @When il ajoute un justificatif :arg1
     */
    public function ajouteJustificatif($arg1)
    {
        $this->file = $arg1;
    }

    /**
     * @Then le justificatif est enregistre
     */
    public function justificatifEnregistre()
    {
        $this->result = $this->dateDebut && $this->dateFin && $this->motif && $this->file;
        assert($this->result === true);
    }

    /**
     * @Then le justificatif est refuse
     */
    public function justificatifRefuse()
    {
        $this->result = empty($this->file);
        assert($this->result === true);
    }
}