<?php

class Notification
{

    private $idnotification;
    private $iduser;
    private $message;
    private $title;
    private $link;
    private $seen;
    private $date;

    public function __construct($o)
    {
        $this->idnotification = $o['idnotification'];
        $this->iduser = $o['iduser'];
        $this->seen = $o['seen'];
        $date = new DateTime();
        $date->setTimestamp($o["date"]);
        $date->setTimezone(new DateTimeZone('Europe/Paris'));
        $this->date = $date->format('d/m H:i');
        $this->message = $o['message'];
        $this->title = $o['title'];
        $this->link = $o['link'];
    }

    public function getIdnotification()
    {
        return $this->idnotification;
    }


    public function getIduser()
    {
        return $this->iduser;
    }


    public function getSeen()
    {
        return $this->seen;
    }

    public function getDate()
    {
        return $this->date;
    }

    public function getMessage()
    {
        return $this->message;
    }

    public function getTitle()
    {
        return $this->title;
    }

    public function getLink()
    {
        return $this->link;
    }







}