<?php 

require_once "Album.php";


class VinylAlbum extends Album {
    private $rpm;


    public function __construct($title, $artist, $year, $duration, $rpm) {
        parent::__construct($title, $artist, $year, $duration);
        $this->rpm = $rpm;
    }


    public function getRPM() {
        return $this->rpm;
    }


    public function ToArray()
    {
        return parent::ToArray() + ["rpm" => $this->rpm];
    }
}





?>