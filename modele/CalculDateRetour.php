<?php

class CalculDateRetour
{
    function calculerDateRetour(string $dateDebut, string $dateFin): string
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
            $dateRetour->modify('+1 day');

            // Ajuster pour week-end
            $day = $dateRetour->format('N');
            if ($day == 6) $dateRetour->modify('+2 day'); // samedi → lundi
            if ($day == 7) $dateRetour->modify('+1 day'); // dimanche → lundi
            if ($dateRetour->format('H:i:s') >= '17:00:00' || $dateRetour->format('H:i:s') <= '8:00:00') {
                $dateRetour->setTime(8,0,0);
            }
            else if ($dateRetour->format('H:i:s') >= '12:30:00' && $dateRetour->format('H:i:s') <= '14:00:00') {
                $dateRetour->setTime(14, 0, 0);
            }

        }


        return $dateRetour->format('Y-m-d H:i:s');
    }
}