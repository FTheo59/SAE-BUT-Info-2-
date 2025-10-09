<?php

class InfosBDD{
    private $host="localhost";
    private $dbname="sae";
    private $user="lunagllt";
    private $password="yannlepigeon";
    private $port="1234";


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

    public function getPort()
    {
        return $this->port;
    }

}
