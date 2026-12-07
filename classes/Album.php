<?php 

require_once "Exportable.php";
require_once "Logger.php";

abstract class Album implements Exportable {
    use Logger;
    
    private $title;
    private $artist;
    private $year;
    private $duration;


    public function  __construct($title, $artist, $year, $duration) {
        $this->title = $title;
        $this->artist = $artist;
        $this->year = $year;
        $this->duration = $duration;
    }


    public function getTitle() {
        return $this->title;
    }

    public function getArtist() {
        return $this->artist;
    }

    public function getYear() {
        return $this->year;
    }

    public function getDuration() {
        return $this->duration;
    }

    public function ToArray()
    {
        return [
            "title" => $this->title, 
            "artist" => $this->artist, 
            "year" => $this->year,
            "duration" => $this->duration];
    }

}

?>