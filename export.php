<?php 

$data = [];

$albums = include "data/albums.php";

foreach ($albums as $album) {
    $data[] = $album->ToArray();
}

echo json_encode($data);

?>
