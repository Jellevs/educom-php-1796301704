<?php 

trait Logger {

    public static function writeLog ($title) {
        $file = @fopen(__DIR__ . "/../data/log.txt", "a");

        if ($file === false) {
            throw new Exception("Could not open the file");
        }

        fwrite($file, date("Y-m-d") . " " . date("H-i-s") . " - " . $title . PHP_EOL);
        fclose($file);
    }
}


?>