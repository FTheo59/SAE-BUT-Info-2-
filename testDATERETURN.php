<?php


    echo $_SERVER['PHP_SELF'];
    /*
        Faire ceci en mode PHPUnit
     */
    function calculerDateRetour(string $dateDebut, string $dateFin): DateTime
    {
        $start = new DateTime($dateDebut);
        $end = new DateTime($dateFin);

        $dayOfWeek = $end->format('N'); // 1=Lundi ... 7=Dimanche
        $heureFinJournee = ($dayOfWeek == 4 || $dayOfWeek == 6) ? '12:30:00' : '17:00:00';
        $finJournee = new DateTime($end->format('Y-m-d') . " $heureFinJournee");

        if ($start->format('Y-m-d') === $end->format('Y-m-d')) {
            // Même jour : retour = fin de l’absence si avant fin de journée

            if ($end < $finJournee) {
                $dateRetour = clone $end;
                if ($dateRetour->format('H:i:s') >= '12:30:00' && $dateRetour->format('H:i:s') <= '14:00:00') {
                    $dateRetour->setTime(14, 0, 0);
                }
            } else {
                $dateRetour = clone $start;
                $dateRetour->setTime(8, 0, 0); // retour à 08:00

                $dateRetour->modify('+1 day');
                $day = $dateRetour->format('N');
                if ($day == 6) $dateRetour->modify('+2 day'); // samedi → lundi
                if ($day == 7) $dateRetour->modify('+1 day'); // dimanche → lundi
            }
        } else {
            // Absence sur plusieurs jours : retour = lendemain matin
            $dateRetour = clone $end;

            if ($dateRetour->format('H:i:s') >= '17:00:00') {
                $dateRetour->setTime(8,0,0);
                $dateRetour->modify('+1 day');
            }
            else if ($dateRetour->format('H:i:s') >= '12:30:00' && $dateRetour->format('H:i:s') <= '14:00:00') {
                $dateRetour->setTime(14, 0, 0);
            }
            // Ajuster pour week-end
            $day = $dateRetour->format('N');

            if ($day == 6) $dateRetour->modify('+2 day'); // samedi → lundi
            if ($day == 7) $dateRetour->modify('+1 day'); // dimanche → lundi


        }


        return $dateRetour;
    }

// Tableau de tests : [dateDebut, dateFin, description]
$tests = [
    // --- Tests matin ---
    // ------------------- MATIN -------------------

// Lundi matin
    ["Mon. 2025-11-10 08:00:00", "Mon. 2025-11-10 09:30:00", "Lundi matin 1h30"],
    ["Mon. 2025-11-10 09:30:00", "Mon. 2025-11-10 12:30:00", "Lundi matin 3h"],
    ["Mon. 2025-11-10 08:00:00", "Mon. 2025-11-10 12:30:00", "Lundi matin 4h30"],

// Mardi matin
    ["Tue. 2025-11-11 08:00:00", "Tue. 2025-11-11 09:30:00", "Mardi matin 1h30"],
    ["Tue. 2025-11-11 09:30:00", "Tue. 2025-11-11 12:30:00", "Mardi matin 3h"],
    ["Tue. 2025-11-11 11:00:00", "Tue. 2025-11-11 15:30:00", "Mardi matin → après-midi, 4h30"],

// Mercredi matin
    ["Wed. 2025-11-12 08:00:00", "Wed. 2025-11-12 11:30:00", "Mercredi matin 3h"],
    ["Wed. 2025-11-12 09:30:00", "Wed. 2025-11-12 14:00:00", "Matin qui déborde en début d'après-midi"],

// Jeudi matin (même si pas de cours normalement)
    ["Thu. 2025-11-13 08:00:00", "Thu. 2025-11-13 09:30:00", "Jeudi matin 1h30"],
    ["Thu. 2025-11-13 09:30:00", "Thu. 2025-11-13 12:30:00", "Jeudi matin 3h"],

// Vendredi matin
    ["Fri. 2025-11-14 08:00:00", "Fri. 2025-11-14 09:30:00", "Vendredi matin 1h30"],
    ["Fri. 2025-11-14 11:00:00", "Fri. 2025-11-14 15:30:00", "Vendredi matin → après-midi 4h30"],


// ------------------- APRÈS-MIDI -------------------

// Lundi après-midi
    ["Mon. 2025-11-10 14:00:00", "Mon. 2025-11-10 15:30:00", "Lundi après-midi 1h30"],
    ["Mon. 2025-11-10 14:00:00", "Mon. 2025-11-10 17:00:00", "Lundi après-midi 3h"],
    ["Mon. 2025-11-10 14:00:00", "Mon. 2025-11-10 18:30:00", "Lundi après-midi 4h30"],

// Mardi après-midi
    ["Tue. 2025-11-11 15:30:00", "Tue. 2025-11-11 17:00:00", "Mardi après-midi 1h30"],
    ["Tue. 2025-11-11 14:00:00", "Tue. 2025-11-11 17:00:00", "Mardi après-midi 3h"],
    ["Tue. 2025-11-11 14:00:00", "Tue. 2025-11-11 18:30:00", "Mardi après-midi 4h30"],

// Mercredi après-midi
    ["Wed. 2025-11-12 14:00:00", "Wed. 2025-11-12 15:30:00", "Mercredi après-midi 1h30"],
    ["Wed. 2025-11-12 15:30:00", "Wed. 2025-11-12 18:30:00", "Mercredi après-midi 3h"],

// Jeudi après-midi (exceptionnel)
    ["Thu. 2025-11-13 14:00:00", "Thu. 2025-11-13 15:30:00", "Jeudi après-midi exceptionnel 1h30"],
    ["Thu. 2025-11-13 14:00:00", "Thu. 2025-11-13 17:00:00", "Jeudi après-midi exceptionnel 3h"],
    ["Thu. 2025-11-13 15:30:00", "Thu. 2025-11-13 18:30:00", "Jeudi après-midi exceptionnel 3h"],
    ["Thu. 2025-11-13 17:00:00", "Thu. 2025-11-13 18:30:00", "Jeudi après-midi 17h exceptionnel"],

// Vendredi après-midi
    ["Fri. 2025-11-14 14:00:00", "Fri. 2025-11-14 15:30:00", "Vendredi après-midi 1h30"],
    ["Fri. 2025-11-14 15:30:00", "Fri. 2025-11-14 18:30:00", "Vendredi après-midi 3h"],
    ["Fri. 2025-11-14 17:00:00", "Fri. 2025-11-14 18:30:00", "Vendredi après-midi début 17h"],


// ------------------- MULTI-JOURS -------------------

    ["Mon. 2025-11-10 14:00:00", "Tue. 2025-11-11 14:00:00", "Absence 24h l'après-midi → lendemain"],
    ["Tue. 2025-11-11 15:30:00", "Thu. 2025-11-13 15:30:00", "Absence sur plusieurs jours"],
    ["Thu. 2025-11-13 15:30:00", "Fri. 2025-11-14 14:00:00", "Jeudi après-midi → vendredi après-midi"],
    ["Fri. 2025-11-14 14:00:00", "Mon. 2025-11-17 11:00:00", "Du vendredi après-midi au lundi matin"],
    ["Wed. 2025-11-12 11:00:00", "Fri. 2025-11-14 17:00:00", "Multi-jours + vendredi fin de journée"],


// ------------------- WEEK-END -------------------

    ["Sat. 2025-11-15 08:00:00", "Sat. 2025-11-15 17:00:00", "Absence samedi complet"],
    ["Sun. 2025-11-16 08:00:00", "Sun. 2025-11-16 17:00:00", "Absence dimanche complet"],
    ["Sat. 2025-11-15 14:00:00", "Sun. 2025-11-16 17:00:00", "Week-end entier"],
    ["Sun. 2025-11-16 15:30:00", "Mon. 2025-11-17 14:00:00", "Dimanche après-midi → lundi après-midi"],
    ["Sun. 2025-11-16 15:30:00", "Mon. 2025-11-17 12:30:00", "Dimanche après-midi → lundi entre-midi"]

];

// Exécuter chaque test
echo "<h2>Test de calculerDateRetour()</h2>";
echo "<table border='1' cellpadding='5'><tr><th>Début</th><th>Fin</th><th>Description</th><th>Date de retour calculée</th><th>Jour de la semaine</th></tr>";

foreach ($tests as $t) {
    $dateDebut = $t[0];
    $dateFin = $t[1];
    $desc = $t[2];
    $end = new DateTime($dateFin);

    $dateRetour = calculerDateRetour($dateDebut, $dateFin);

    echo "<tr>
            <td>{$desc}</td>
            <td>{$dateDebut}</td>
            <td>{$dateFin}</td>
            <td>{$dateRetour->format('D Y-m-d H:i:s')}</td>
            <td>{$end->format('N')}</td>
          </tr>";
}

echo "</table>";
?>