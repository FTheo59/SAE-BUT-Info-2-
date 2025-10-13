<?php

/// informations de connexion a la base de données
$host="aws-1-eu-west-3.pooler.supabase.com";
$dbname="postgres";
$user="postgres.meqgvgevblssxfgmlern";
$password="mW2iIAfjVXiKjk9v";

/// requète pour recevoir toutes les absences de tout les élèves
try {
    $pdo = new PDO("pgsql:host=$host;dbname=$dbname", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = "
        SELECT Absence.idAbs, Absence.dateStart, Absence.dateEnd, Absence.class, Account.fname, Account.lname, Proof.motif, ProofExamine.approved
        FROM Absence
        INNER JOIN Account ON Absence.idUser = Account.idUser
        LEFT JOIN Proof ON Absence.idProof = Proof.idProof
        LEFT JOIN ProofExamine ON Proof.idProof = ProofExamine.idProof
        ORDER BY Absence.dateStart DESC
        WHERE Account.role = 3;
    ";

    $stmt = $pdo->query($query);
    $absences = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $students = [];
    foreach ($absences as $absence) {
        $reason = "Non justifiée";
        if ($absence['approved'] === true || $absence['approved'] === 't') {
            $reason = $absence['motif'] ?: "Justifiée";
        } elseif ($absence['motif'] && $absence['approved'] === null) {
            $reason = "À valider - " . $absence['motif'];
        } elseif ($absence['motif']) {
            $reason = $absence['motif'];
        }

        $students[] = [
            'name' => $absence['fname'] . ' ' . $absence['lname'],
            'reason' => $reason,
            'class' => $absence['class'] ?: 'N/A',
            'dateStart' => $absence['datestart'],
            'dateEnd' => $absence['dateend']
        ];
    }
/// en cas d'échec de la connexion avec la bdd, tewter l'affichage avec des utilisateur de test
} catch(PDOException $e) {
    $students = [
        ['name' => "Alice Dupont", 'reason' => "Maladie", 'class' => "L3 Info", 'dateStart' => date('Y-m-d'), 'dateEnd' => date('Y-m-d')],
        ['name' => "Jean Martin", 'reason' => "Voyage", 'class' => "L2 Info", 'dateStart' => date('Y-m-d'), 'dateEnd' => date('Y-m-d')],
        ['name' => "Sophie Leroy", 'reason' => "Non justifiée", 'class' => "L1 Info", 'dateStart' => date('Y-m-d'), 'dateEnd' => date('Y-m-d')]
    ];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styleListAbs.css">
    <title>élèves absents - proto</title>
</head>
<body>
<div class="app" aria-label="Application de Gestion des Absences">
    <aside class="sidebar" aria-label="Barre Latérale de Navigation">
        <div><strong>Menu des Absences</strong></div>
        <ul>
            <li><a href="?filter=all">Liste des Absents</a></li>
            <li><a href="?filter=justified">Absences Justifiées</a></li>
            <li><a href="?filter=pending">Absences à Valider</a></li>
            <li><a href="?filter=unjustified">Absences Injustifiées</a></li>
        </ul>
    </aside>

    <main class="main">
        <div class="controls">
            <input class="search" type="search" placeholder="Recherche" aria-label="Rechercher"/>
            <button id="ToogleResearch">Rechercher</button>
        </div>

        <section class="missing-list-wrapper" aria-label="Liste absents">
            <div id="viewport" class="viewport" tabindex="0" role="listbox" aria-label="Liste des eleves absents"></div>
        </section>
    </main>
</div>

<script>
    const students = <?= json_encode($students) ?>;

    const viewport = document.getElementById("viewport");

    function displayStudents(list) {
        viewport.innerHTML = "";
        if (list.length === 0) {
            viewport.innerHTML = "<p style='padding: 20px;'>Aucun élève trouvé.</p>";
            return;
        }

        list.forEach(student => {
            const div = document.createElement("div");
            div.style.cssText = "padding: 15px; margin: 10px 0; background: white; border: 1px solid #ddd; border-radius: 8px;";
            div.innerHTML = `
                <strong>${student.name}</strong> - ${student.class}<br>
                <span style="color: #666;">Motif: ${student.reason}</span><br>
                <small>Du ${new Date(student.dateStart).toLocaleDateString('fr-FR')} au ${new Date(student.dateEnd).toLocaleDateString('fr-FR')}</small>
            `;
            viewport.appendChild(div);
        });
    }

    displayStudents(students);

    document.getElementById("ToogleResearch").addEventListener("click", () => {
        const searchValue = document.querySelector(".search").value.toLowerCase();
        const filtered = students.filter(s =>
            s.name.toLowerCase().includes(searchValue) ||
            s.class.toLowerCase().includes(searchValue) ||
            s.reason.toLowerCase().includes(searchValue)
        );
        displayStudents(filtered);
    });

    document.querySelector(".search").addEventListener("keyup", (e) => {
        if (e.key === "Enter") {
            document.getElementById("ToogleResearch").click();
        }
    });

    const urlParams = new URLSearchParams(window.location.search);
    const filter = urlParams.get('filter');
    if (filter) {
        let filtered = students;
        switch(filter) {
            case 'justified':
                filtered = students.filter(s => s.reason !== "Non justifiée" && !s.reason.includes("À valider"));
                break;
            case 'pending':
                filtered = students.filter(s => s.reason.includes("À valider"));
                break;
            case 'unjustified':
                filtered = students.filter(s => s.reason === "Non justifiée");
                break;
        }
        displayStudents(filtered);
    }
</script>
</body>
</html>