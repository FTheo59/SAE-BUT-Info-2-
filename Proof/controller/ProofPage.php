<?php
require "../../init.php";
include "../../InfosBDD.php";
require_once "../Vue/proofpage.php";

// Configuration Cloudflare R2
$CLOUDFLARE_ACCOUNT_ID = '9e389e0ebab62cde9684c1098863ba7b';
$CLOUDFLARE_ACCESS_KEY_ID = '7a324722577342da038e679c81c918f1';
$CLOUDFLARE_SECRET_ACCESS_KEY = 'ee50cd7f516f8735272774293b6c9fc91286479d4f1f8a31eb4e86aabd4662b4';
$CLOUDFLARE_BUCKET_NAME = 'justificatifs-sae';
$CLOUDFLARE_ENDPOINT = "https://9e389e0ebab62cde9684c1098863ba7b.eu.r2.cloudflarestorage.com/justificatifs-sae";

$hostDBB = new InfosBDD();
$host = $hostDBB->getHost();
$dbname = $hostDBB->getDBname();
$username = $hostDBB->getUser();
$password = $hostDBB->getPassword();
$port = $hostDBB->getPort();

$pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

?>





<?php
if (isset($_POST['Soumettre'])) {
    if (isset($_SESSION["idUser"])) {
        $motif = $_POST['motif'];
        $description = $_POST['description'];

        // Génération du nom du justificatif au format demandé
        $prenom = $_SESSION["fname"] ?? '';
        $nom = $_SESSION["lname"] ?? '';
        $timestamp = time();
        $nomFichier = $_FILES['proof']["name"];

        // Format: prenom.nom/timestamp-nomdufichier.pdf
        $justificatif = strtolower($prenom) . '.' . strtolower($nom) . '/' . $timestamp . '-' . $nomFichier;

        $dateDebut = str_replace("T", " ", $_POST['dateDebut']) . ":00";
        $dateFin   = str_replace("T", " ", $_POST['dateFin']) . ":00";

        $req = $pdo->prepare('
        INSERT INTO proof
        VALUES (DEFAULT, :dateDebut, :dateFin, :motif, :proof, :comment)
    ');

        $req->bindParam(":dateDebut", $dateDebut);
        $req->bindParam(":dateFin", $dateFin);
        $req->bindParam(":motif", $motif);
        $req->bindParam(":proof", $justificatif);
        $req->bindParam(":comment", $description);

        $req->execute();

//        echo "<script>alert('Justificatif enregistré avec succès !');</script>";
    }
}
?>

<?php
//// === Configuration Cloudflare R2 ===
//$accountId = '9e389e0ebab62cde9684c1098863ba7b';
//$accessKey = '7a324722577342da038e679c81c918f1';
//$secretKey = 'ee50cd7f516f8735272774293b6c9fc91286479d4f1f8a31eb4e86aabd4662b4';
//$bucket = 'justificatifs-sae';
//$endpoint = "https://9e389e0ebab62cde9684c1098863ba7b.eu.r2.cloudflarestorage.com/justificatifs-sae";
//
//// === Fichier envoyé depuis ton formulaire ===
//if (isset($_FILES['proof']) && $_FILES['proof']['error'] === UPLOAD_ERR_OK) {
//    $fileName = basename($_FILES['proof']['name']);
//    $fileTmp = $_FILES['proof']['tmp_name'];
//    $fileData = file_get_contents($fileTmp);
//
//    // === Informations nécessaires à la signature ===
//    $method = "PUT";
//    $date = gmdate("D, d M Y H:i:s T"); // Date au format HTTP
//    $resource = "/$bucket/$fileName";
//    $contentType = "application/octet-stream"; // ou le vrai type MIME
//
//    // === Construction de la signature AWS v2 (compatible R2) ===
//    $stringToSign = "$method\n\n$contentType\n$date\n$resource";
//    $signature = base64_encode(hash_hmac("sha1", $stringToSign, $secretKey, true));
//
//    $authorization = "AWS $accessKey:$signature";
//
//    // === Préparation de la requête cURL ===
//    $ch = curl_init("$endpoint$resource");
//    curl_setopt_array($ch, [
//            CURLOPT_PUT => true,
//            CURLOPT_INFILE => fopen($fileTmp, "r"),
//            CURLOPT_INFILESIZE => strlen($fileData),
//            CURLOPT_RETURNTRANSFER => true,
//            CURLOPT_HTTPHEADER => [
//                    "Date: $date",
//                    "Authorization: $authorization",
//                    "Content-Type: $contentType",
//            ],
//    ]);
//
//    // === Exécution ===
//    $response = curl_exec($ch);
//    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
//    curl_close($ch);
//
//    if ($status >= 200 && $status < 300) {
//        echo "✅ Upload réussi !<br>";
//        echo "Nom du fichier : $fileName<br>";
//        echo "URL publique (si bucket public) :<br>";
//        echo "$endpoint/$bucket/$fileName";
//    } else {
//        echo "❌ Erreur lors de l'upload (HTTP $status):<br>";
//        echo "<pre>$response</pre>";
//    }
//} else {
//    echo "Aucun fichier envoyé.";
//}
?>