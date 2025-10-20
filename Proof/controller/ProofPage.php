<?php
require "../../init.php";
include "../../InfosBDD.php";
require_once "../Vue/proofpage.php";
require_once "../../modele/Proof.php";

$SUPABASE_URL = 'https://meqgvgevblssxfgmlern.supabase.co/';
$SUPABASE_ANON_KEY = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im1lcWd2Z2V2Ymxzc3hmZ21sZXJuIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NTg3MTcwNTAsImV4cCI6MjA3NDI5MzA1MH0.3WVzYc7VYWDS5182uNLiz3sR4OIvCHDKqUAII7HiIDM';

$proofverif = new Proof();
$hostDBB = new InfosBDD();
$host = $hostDBB->getHost();
$dbname = $hostDBB->getDBname();
$username = $hostDBB->getUser();
$password = $hostDBB->getPassword();
$port = $hostDBB->getPort();

try {
    $conn = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $session = $_SESSION['idUser'] =
            ['email' => 'dephine.milice@uphf.fr',
                    'iduser' => -1,
                    'lname' => 'Delphine',
                    'fname' => 'Milice',
                    'role' => 0
            ];
    ?>

    <?php

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (isset($_SESSION["user"])) {
            $email = $_SESSION['user']["email"];
            $idUser = $_SESSION['user']["iduser"];
            $fname = $_SESSION['user']["fname"];
            $lname = $_SESSION['user']["lname"];

            $dateDebut = $_POST['dateDebut'];
            $dateFin = $_POST['dateFin'];
            $motif = $_POST['motif'];
            $description = $_POST['description'];
            $justificatif = $_POST['justificatif'];


            $req = $conn->prepare('
            INSERT INTO Proof
            VALUES (DEFAULT, :idUser, :dateDebut, :dateFin, :motif, :justificatif, :comment)');
            $req->bindParam(":idUser", $idUser);
            $req->bindParam(":dateDebut", $dateDebut);
            $req->bindParam(":dateFin", $dateFin);
            $req->bindParam(":motif", $motif);
            $req->bindParam(":justificatif", $justificatif);
            $req->bindParam(":comment", $description);


            if ($req->execute()) {
                echo("insertion réussie");
            } else {
                echo("pas réussie");
            }
            $req = null;
        } else {
            echo("ok");
        }


    }
    $conn = null;
} catch (PDOException $e) {
    echo $e->getMessage();
}
require_once "../Vue/proofpage.php";
?>

<script>
    // Variables PHP → JS (uniquement pour l'envoi du fichier)
    const SUPABASE_URL = <?= json_encode($SUPABASE_URL) ?>;
    const SUPABASE_ANON_KEY = <?= json_encode($SUPABASE_ANON_KEY) ?>;
    const USER_EMAIL = <?= json_encode($_SESSION['user']['email'] ?? '') ?>;

    // Création du client Supabase (sans logique de session/BDD)
    const supabaseClient = window.supabase.createClient(SUPABASE_URL, SUPABASE_ANON_KEY);

    // Cible le champ fichier et le formulaire existants
    const form = document.querySelector('form[action="../controller/ProofPage.php"]');
    const fileInput = form ? form.querySelector('input[name="justificatif"]') : null;

    // Crée/maintient un champ caché pour transmettre le chemin du fichier uploadé au backend PHP
    function ensureHiddenPathInput() {
        if (!form) return null;
        let hidden = form.querySelector('input[name="justificatif_path"]');
        if (!hidden) {
            hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'justificatif_path';
            form.appendChild(hidden);
        }
        return hidden;
    }

    async function uploadFile(file) {
        if (!file) return {ok: false, error: 'Aucun fichier sélectionné.'};
        if (file.type !== 'application/pdf') {
            return {ok: false, error: 'Le fichier doit être un PDF.'};
        }

        // Nom du fichier : horodatage + nom
        const filename = Date.now() + '_' + encodeURIComponent(file.name);

        // Dossier : partie avant le @ dans l’email (fallback si vide)
        const username = (USER_EMAIL && USER_EMAIL.includes('@')) ? USER_EMAIL.split('@')[0] : 'anonymous';
        const bucket = 'justificatifs'; // Adapter si besoin
        const object_path = username + '/' + filename;

        // Upload vers Supabase Storage
        const {error} = await supabaseClient
            .storage
            .from(bucket)
            .upload(object_path, file, {
                cacheControl: '3600',
                upsert: false
            });

        if (error) {
            console.error('Erreur upload Supabase:', error);
            return {ok: false, error: error.message};
        }

        return {ok: true, path: object_path};
    }

    if (fileInput && form) {
        // Upload dès que l'utilisateur choisit un fichier
        fileInput.addEventListener('change', async () => {
            const file = fileInput.files && fileInput.files[0];
            const result = await uploadFile(file);
            if (!result.ok) {
                alert(result.error);
                return;
            }
            const hidden = ensureHiddenPathInput();
            if (hidden) hidden.value = result.path;
            // Optionnel: informer l'utilisateur
            alert('Fichier envoyé avec succès.');
        });
    }
</script>