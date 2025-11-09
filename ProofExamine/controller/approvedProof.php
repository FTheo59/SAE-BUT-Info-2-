
<?php
require_once "../../init.php";
require "../../InfosBDD.php";



try {
    $pdoc = new InfosBDD();
    $pdo = $pdoc->connexion();

    // Check if a proof ID ('id2') has been sent via POST
    if (isset($_POST['id2'])) {
        // If the "validation" button was clicked
        if (isset($_POST['validation'])) {
            // SQL query: mark the proof as approved and blocked
            $stmt = $pdo->prepare("
            UPDATE proofexamine SET approved = true, blocked = true, date = now(), comment = :comment WHERE idproof = :id
        ");
            // Bind the proof ID parameter to the query
            $stmt->bindParam(":id", $_POST['id2']);
            $stmt->bindParam(":comment", $_POST['comment']);
            $stmt->execute();

            // Redirect the user back to the proof examination page
            header('Location: ../controller/proofexamine.php' );
            exit();

        }

        // If the "invalidation" button was clicked
        if (isset($_POST["invalidation"])) {
            // SQL query: mark the proof as not approved, blocked, and set the current timestamp
            $stmt = $pdo->prepare("
                UPDATE proofexamine SET approved = false, blocked = true, date = now(), comment = :comment WHERE idproof = :id
            ");
            // Bind the proof ID parameter to the query
            $stmt->bindParam(":id", $_POST["id2"]);
            $stmt->bindParam(":comment", $_POST['comment']);
            $stmt->execute();

            // Redirect the user back to the proof examination page
            header('Location: ../controller/proofexamine.php' );
            exit();

        }
    }
} catch (PDOException $e) {
    echo $e;
}
