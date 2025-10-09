<?php

class InfosBDD{
    private $host="aws-1-eu-west-3.pooler.supabase.com";
    private $dbname="postgres";
    private $user="postgres.meqgvgevblssxfgmlern";
    private $password="mW2iIAfjVXiKjk9v";
    private $port = "6543";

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

    /**
     * @return string
     */
    public function getPort(): string
    {
        return $this->port;
    }

}
