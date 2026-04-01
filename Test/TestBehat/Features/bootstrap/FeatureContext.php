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
        $this->dateDebut = new DateTime($arg1);
    }

    /**
     * @When il saisit une date de fin :arg1
     */
    public function saisitDateFin($arg1)
    {
        $this->dateFin = new DateTime($arg1);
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
        $this->result =
            $this->dateDebut &&
            $this->dateFin &&
            $this->motif &&
            $this->file &&
            $this->dateFin > $this->dateDebut;

        assert($this->result === true);
    }

    /**
     * @Then le justificatif est refuse
     */
    public function justificatifRefuse()
    {
        $this->result =
            empty($this->file) ||
            !$this->dateDebut ||
            !$this->dateFin ||
            !$this->motif ||
            $this->dateFin <= $this->dateDebut;

        assert($this->result === true);
    }


    private $allAbsences;
    private $selectedAbsences;
    private $unselectedAbsences;
    private $comment;
    private $approved = [];

    /**
     * @Given un justificatif existe avec des absences
     */
    public function justificatifExiste()
    {
        // simulation de 3 absences liées au justificatif
        $this->allAbsences = [1, 2, 3];
        $this->selectedAbsences = [];
        $this->approved = [];
    }

    /**
     * @When le responsable selectionne les absences :arg1
     */
    public function selectionneAbsences($arg1)
    {
        $this->selectedAbsences = array_map('intval', explode(',', $arg1));
        $this->unselectedAbsences = array_diff($this->allAbsences, $this->selectedAbsences);
    }

    /**
     * @When le responsable ne selectionne aucune absence
     */
    public function aucuneSelection()
    {
        $this->selectedAbsences = [];
        $this->unselectedAbsences = $this->allAbsences;
    }

    /**
     * @When il ajoute un commentaire :arg1
     */
    public function ajouteCommentaire($arg1)
    {
        $this->comment = $arg1;
    }

    /**
     * @When il valide le justificatif
     */
    public function valideJustificatif()
    {
        // Simulation logique de ton contrôleur

        // Absences validées
        foreach ($this->selectedAbsences as $abs) {
            $this->approved[$abs] = true;
        }

        // Absences refusées
        foreach ($this->unselectedAbsences as $abs) {
            $this->approved[$abs] = false;
        }

        $this->result = true;
    }

    /**
     * @Then les absences selectionnees sont approuvees
     */
    public function verifierAbsencesApprouvees()
    {
        foreach ($this->selectedAbsences as $abs) {
            assert(isset($this->approved[$abs]) && $this->approved[$abs] === true);
        }
    }

    /**
     * @Then les autres absences sont refusees
     */
    public function verifierAbsencesRefusees()
    {
        foreach ($this->unselectedAbsences as $abs) {
            assert(isset($this->approved[$abs]) && $this->approved[$abs] === false);
        }
    }

    /**
     * @Then toutes les absences sont refusees
     */
    public function toutesRefusees()
    {
        foreach ($this->allAbsences as $abs) {
            assert(isset($this->approved[$abs]) && $this->approved[$abs] === false);
        }
    }

    /**
     * @Then le justificatif est traite quand meme
     */
    public function justificatifTraite()
    {
        assert($this->result === true);
    }
}