<?php

use PHPUnit\Framework\TestCase;


require '../modele/CalculDateRetour.php';

class CalculDateRetourTest extends TestCase
{
    private $service;

    protected function setUp()
    {
        $this->service = new CalculDateRetour();
    }

    /**
     * @dataProvider absenceProvider
     */
    public function testCalculerDateRetour(string $dateDebut, string $dateFin, string $expected, string $description)
    {
        $result = $this->service->calculerDateRetour($dateDebut, $dateFin);

        $this->assertEquals(
            $expected,
            $result,
            "Échec pour : $description (Entrée: $dateDebut à $dateFin)"
        );
    }

    public function absenceProvider()
    {
        return [
            // --- MÊME JOUR : MATIN ---
            ["2025-11-10 08:00:00", "2025-11-10 09:30:00", "2025-11-10 09:30:00", "Lundi matin 1h30"],
            ["2025-11-10 09:30:00", "2025-11-10 12:30:00", "2025-11-10 14:00:00", "Lundi matin → Midi (pause)"],
            ["2025-11-10 08:00:00", "2025-11-10 12:30:00", "2025-11-10 14:00:00", "Lundi matin 4h30"],

            // --- MÊME JOUR : APRÈS-MIDI ---
            ["2025-11-10 14:00:00", "2025-11-10 15:30:00", "2025-11-10 15:30:00", "Lundi après-midi 1h30"],
            ["2025-11-10 14:00:00", "2025-11-10 17:00:00", "2025-11-11 08:00:00", "Lundi après-midi → Fin de journée (retour lendemain)"],
            ["2025-11-11 14:00:00", "2025-11-11 18:30:00", "2025-11-12 08:00:00", "Mardi après-midi → Dépassement 17h"],

            // --- CAS DU JEUDI (Heure de fin spécifique 12:30) ---
            ["2025-11-13 08:00:00", "2025-11-13 12:30:00", "2025-11-14 08:00:00", "Jeudi matin → Retour vendredi car fin à 12:30"],
            ["2025-11-13 14:00:00", "2025-11-13 17:00:00", "2025-11-14 08:00:00", "Jeudi après-midi (déjà fini à 12:30) → Retour vendredi"],

            // --- MULTI-JOURS ---
            ["2025-11-10 14:00:00", "2025-11-11 14:00:00", "2025-11-11 14:00:00", "Absence 24h"],
            ["2025-11-12 11:00:00", "2025-11-14 17:00:00", "2025-11-17 08:00:00", "Multi-jours → finit vendredi soir, retour lundi"],

            // --- WEEK-END ---
            ["2025-11-14 14:00:00", "2025-11-15 10:00:00", "2025-11-17 10:00:00", "Finit samedi matin → retour lundi même heure"],
            ["2025-11-14 14:00:00", "2025-11-14 18:30:00", "2025-11-17 08:00:00", "Finit vendredi soir → retour lundi 08:00"],
            ["2025-11-15 08:00:00", "2025-11-15 17:00:00", "2025-11-17 08:00:00", "Samedi complet → retour lundi 08:00"],
            ["2025-11-16 15:30:00", "2025-11-17 12:30:00", "2025-11-17 14:00:00", "Dimanche → Lundi midi"],
        ];
    }
}