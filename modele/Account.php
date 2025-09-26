<?php

class Account
{
    private $iduser;
    private $email;
    private $lname;
    private $fname;
    private $role;

    public function __construct($e) {
        $this->iduser = $e['iduser'];
        $this->email = $e['email'];
        $this->lname = $e['lname'];
        $this->fname = $e['fname'];
        $this->role = $e['role'];
    }

    public function getIduser(): mixed
    {
        return $this->iduser;
    }

    public function setIduser(mixed $iduser)
    {
        $this->iduser = $iduser;
    }

    public function getEmail(): mixed
    {
        return $this->email;
    }

    public function setEmail(mixed $email)
    {
        $this->email = $email;
    }

    public function getLname(): mixed
    {
        return $this->lname;
    }

    public function setLname(mixed $lname)
    {
        $this->lname = $lname;
    }

    public function getFname(): mixed
    {
        return $this->fname;
    }

    public function setFname(mixed $fname)
    {
        $this->fname = $fname;
    }

    public function getRole(): mixed
    {
        return $this->role;
    }

    public function setRole(mixed $role)
    {
        $this->role = $role;
    }

}