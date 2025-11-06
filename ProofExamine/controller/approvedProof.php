
<?php
require_once "../../init.php";
require "../../InfosBDD.php";



try {
    $pdoc = new InfosBDD();
    $pdo = $pdoc->connexion();

    if (isset($_POST['id2'])) {
        if (isset($_POST['validation'])) {
            $stmt = $pdo->prepare("
            UPDATE proofexamine SET approved = true, blocked = true, date = now() WHERE idproof = :id
        ");
            $stmt->bindParam(":id", $_POST['id2']);
            $stmt->execute();

            header('Location: ../controller/proofexamine.php' );
            exit();

        }

        if (isset($_POST["invalidation"])) {
            $stmt = $pdo->prepare("
                UPDATE proofexamine SET approved = false, blocked = true, date = now() WHERE idproof = :id
            ");
            $stmt->bindParam(":id", $_POST["id2"]);
            $stmt->execute();

            header('Location: ../controller/proofexamine.php' );
            exit();

        }
    }
} catch (PDOException $e) {
    echo $e;
}
