<?php

class InfosBDD{
    private $host="iutinfo-sgbd.uphf.fr";
    private $dbname="iutinfo";
    private $user="iutinfo";
    private $password="fuckyoumirouan";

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

}