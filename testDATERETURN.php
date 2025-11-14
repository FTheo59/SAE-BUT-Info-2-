<?php
function calculerDateRetour(string $dateDebut, string $dateFin): string
{
    $start = new DateTime($dateDebut);
    $end = new DateTime($dateFin);

    $dayOfWeek = $end->format('N'); // 1=Lundi ... 7=Dimanche
    $heureFinJournee = ($dayOfWeek == 4 || $dayOfWeek == 6) ? '12:30:00' : '17:00:00';
    $finJournee = new DateTime($end->format('Y-m-d') . " $heureFinJournee");


    $dateRetour = ($end <= $finJournee) ? $end : $finJournee;
    echo $end->format("D, d M Y H:i:s") . ' .  .  .      ' . $finJournee->format("D, d M Y H:i:s") . '  ';
    if ($start->format('Y-m-d') === $end->format('Y-m-d')) {
        // Même jour : retour = fin de l’absence si avant fin de journée

        $dateRetour;
        if ($end < $finJournee) {
            $dateRetour = $end;
        }else{
            $dateRetour = clone $start;
            $dateRetour->modify('+1 day');
            $day = $dateRetour->format('N');
            if ($day == 6) $dateRetour->modify('+2 day'); // samedi → lundi
            if ($day == 7) $dateRetour->modify('+1 day'); // dimanche → lundi
        }
    } else {
        // Absence sur plusieurs jours : retour = lendemain matin
        $dateRetour = clone $end;
        $dateRetour->modify('+1 day');

        // Ajuster pour week-end
        $day = $dateRetour->format('N');
        if ($day == 6) $dateRetour->modify('+2 day'); // samedi → lundi
        if ($day == 7) $dateRetour->modify('+1 day'); // dimanche → lundi

        $dateRetour->setTime(8, 0, 0); // retour à 08:00
    }
    echo ' . . . ' . $dateRetour->format("D, d M Y H:i:s") . '<br>';

    return $dateRetour->format('D Y-m-d H:i:s');
}

// Tableau de tests : [dateDebut, dateFin, description]
$tests = [
    ["Mon. 2025-11-10 08:00:00", "Mon. 2025-11-10 09:30:00", "Même jour, cours normal"],
    ["Fri. 2025-11-07 08:00:00", "Fri. 2025-11-07 17:00:00", "Fin un vendredi"],
    ["Thu. 2025-11-06 08:00:00", "Thu. 2025-11-06 12:30:00", "Jeudi midi, cours fini à 12:30"],
    ["Tue. 2025-11-04 08:00:00", "Wed. 2025-11-05 17:00:00", "Absence sur plusieurs jours"],
    ["Sat. 2025-11-08 08:00:00", "Sat. 2025-11-08 17:00:00", "Absence un samedi"],
    ["Sun. 2025-11-09 08:00:00", "Sun. 2025-11-09 17:00:00", "Absence un dimanche"],
    ["Thu. 2025-11-06 08:00:00", "Thu. 2025-11-06 17:00:00", "Jeudi fin après 12:30"],
    ["Fri. 2025-11-07 08:00:00", "Mon. 2025-11-10 17:00:00", "Absence prolongée du vendredi au lundi"],
    ["Thu. 2025-11-06 08:00:00", "Sun. 2025-11-09 17:00:00", "Absence sur plusieurs jours incluant week-end"],
    ["Thu. 2025-11-06 09:00:00", "Thu. 2025-11-06 10:30:00", "Absence courte jeudi matin"]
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
            <td>{$dateDebut}</td>
            <td>{$dateFin}</td>
            <td>{$desc}</td>
            <td>{$dateRetour}</td>
            <td>{$end->format('N')}</td>
          </tr>";
}

echo "</table>";
?>