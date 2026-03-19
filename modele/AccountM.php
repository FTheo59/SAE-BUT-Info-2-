<?php
// On utilise __DIR__ pour partir du dossier "modele"
include_once __DIR__ . "/../init.php";
// On remonte d'un cran pour trouver InfosBDD à la racine depuis le dossier modele
include_once __DIR__ . "/../InfosBDD.php";

class AccountM {
    private $conn;

    public function __construct() {
        $hostDBB = new InfosBDD();
        // Attention à la minuscule : connexion()
        $this->conn = $hostDBB->connexion();
    }

    public function getUserByEmail($email) {
        $query = "SELECT * FROM account WHERE LOWER(email) LIKE LOWER(:email)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function updatePassword($idUser, $newPassword) {
        $query = "UPDATE Account SET password = :password WHERE idUser = :idUser";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':idUser', $idUser);
        $stmt->bindValue(':password', password_hash($newPassword, PASSWORD_DEFAULT));
        return $stmt->execute();
    }


    public function getUserPassword($idUser) {
        $query = "SELECT password FROM Account WHERE idUser = :idUser";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':idUser', $idUser);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['password'];
    }

    public function verifyPassword($inputPassword, $storedPassword) {
        $check = password_verify($inputPassword, $storedPassword);
        // DEBUG : À supprimer après le test
        // var_dump("Input: " . $inputPassword);
        // var_dump("Match: " . ($check ? 'OUI' : 'NON'));
        return $check;
    }




    public function emailExists($email) {
        $query = "SELECT COUNT(*) FROM Account WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    public function createAccount($email, $lastname, $firstname, $type, $password) {
        if ($this->emailExists($email)) {
            throw new Exception("Un compte avec cet email existe déjà.");
        }

        $query = "INSERT INTO Account(email, lname, fname, role, password) 
                  VALUES (:email, :lnameuser, :fnameuser, :typeuser, :password)";

        try {
            $stmt = $this->conn->prepare($query);
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':lnameuser', $lastname);
            $stmt->bindParam(':fnameuser', $firstname);
            $stmt->bindParam(':typeuser', $type);
            $stmt->bindParam(':password', $hashedPassword);

            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            throw new Exception("Erreur lors de la création du compte : " . $e->getMessage());
        }
    }

}