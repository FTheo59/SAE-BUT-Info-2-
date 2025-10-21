<?php

class InfosBDD{
    private $host="iutinfo-sgbd.uphf.fr";
    private $dbname="iutinfo369";
    private $user="iutinfo369";
    private $password="TAbyIrCd";
    private $port = 5432;

    public function getPort(): int
    {
        return $this->port;
    }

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

    public function connexion() : PDO
    {
        $host = $this->host;
        $dbname = $this->dbname;
        $user = $this->user;
        $password = $this->password;
        $port = $this->port;
        $conn = new PDO("pgsql:host=$host;dbname=$dbname, port=$port", $user, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conn->setAttribute(PDO::ATTR_PERSISTENT, true);
        return $conn;
    }
}
