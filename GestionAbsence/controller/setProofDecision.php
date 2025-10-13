<?php
require_once "../../init.php";
include_once "../../InfosBDD.php";

// Lecture du JSON envoyé
$data = json_decode(file_get_contents('php://input'), true);
$proof_id = $data['proof_id'] ?? null;
$decision = $data['decision'] ?? null;
$comment = $data['comment'] ?? null; // Nouveau champ pour le commentaire

if (!$proof_id || !$decision) {
    http_response_code(400);
    echo json_encode([
        'message' => 'Paramètres manquants',
        'debug' => [
            'proof_id' => $proof_id,
            'decision' => $decision,
            'comment' => $comment
        ]
    ]);
    exit;
}

$hostDBB = new InfosBDD();
$host = $hostDBB->getHost();
$dbname = $hostDBB->getDBname();
$user = $hostDBB->getUser();
$password = $hostDBB->getPassword();
$port = $hostDBB->getPort();

try {
    $conn = new PDO("pgsql:host=$host;port=$port;dbname=$dbname;sslmode=require", $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    // 1. Mise à jour du commentaire dans la table proof si présent
    if ($comment !== null && $comment !== '') {
        // Si la colonne s'appelle 'commentaire' dans la BDD, corrigez ici :
        $requ = $conn->prepare('UPDATE public.proof SET comment = :comment WHERE idproof = :id');
        $requ->execute([':comment' => $comment, ':id' => $proof_id]);
    }

    // 2. Enregistrement de la décision dans la table proofexamine
    switch ($decision) {
        case 'accept':
            $approved = true;
            $blocked = false;
            break;
        case 'refuse_new':
            $approved = false;
            $blocked = false;
            break;
        case 'refuse':
            $approved = false;
            $blocked = true;
            break;
        default:
            http_response_code(400);
            echo json_encode(['message' => 'Décision invalide']);
            exit;
    }

    // Conversion explicite en chaîne pour PostgreSQL
    $requ = $conn->prepare('INSERT INTO public.proofexamine (idproof, approved, blocked, date) VALUES (:idproof, :approved, :blocked, NOW())');
    $requ->execute([
        ':idproof' => $proof_id,
        ':approved' => $approved ? 'true' : 'false',
        ':blocked' => $blocked ? 'true' : 'false'
    ]);

    echo json_encode(['message' => 'Décision enregistrée avec succès']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['message' => 'Erreur serveur : ' . $e->getMessage()]);
}
?>
