<?php

class InfosBDD{
    private $host="iutinfo-sgbd.uphf.fr";
    private $dbname="iutinfo349";
    private $user="iutinfo349";
    private $password="1PSMdK2i";

    public function getHost()
    {
        return $this->host;
    }

    public function getDbname()
    {
        return $this->dbname;
    }

    public function getUser()
    {
        return $this->user;
    }

    public function getPassword()
    {
        return $this->password;
    }

    function connexion() {
        try {
            $host = $this->host;
            $dbname = $this->dbname;
            $user = $this->user;
            $password = $this->password;
            $conn = new PDO("pgsql:host=$host;dbname=$dbname", $user, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $conn->setAttribute(PDO::ATTR_PERSISTENT, true);
            return $conn;
        }
        catch (PDOException $e) {
            echo $e->getMessage();
        }
    }

}
