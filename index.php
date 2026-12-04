<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <header>
        <h1> Mijn platenkast</h1>
        <?php echo "Today is " . date("d-m-Y") ?>
    </header>

    <section>
        <?php 
        $albums = [["albumtitel" => "abbey road", "artiest" => "the beatles", "jaar" => 1969, "speelduur" => 2832],
                ["albumtitel" => "rumours", "artiest" => "fleetwood mac", "jaar" => 1977, "speelduur" => 2390],
                ["albumtitel" => "thriller", "artiest" => "michael jackson", "jaar" => 1982, "speelduur" => 2539]]
        ?>

        <table>
            <tr>
                <th>albumtitel</th>
                <th>artiest</th>
                <th>jaar</th>
                <th>speelduur</th>
            </tr>

            <?php
                function convertSpeelduur($speelduur) {
                    $minuten = $speelduur / 60 ;
                }

            
            
            ?>

            <?php 
                foreach ($albums as $album) { ?>
                    <tr>
                        <td><?php echo $album["albumtitel"] ?></td>
                        <td><?php echo $album["artiest"] ?></td>
                        <td><?php echo $album["jaar"] ?></td>
                        <td><?php echo $album["speelduur"] ?></td>
                    </tr>
                <?php } ?>



        
        </table>
    </section>
</body>
</html>