<?php


    $albums = include "data/albums.php";

    function formatDuration(int $duration) {
        $minutes = intdiv($duration, 60);
        $seconds = $duration % 60;
        return sprintf("%d:%02d", $minutes, $seconds);
    }

    $search = $_GET["search"] ?? "";

    if (!empty($search)) {
        $new_album = [];
        foreach ($albums as $album) {

            if (str_contains(strtolower($album->getTitle()), strtolower($search)) || (str_contains(strtolower($album->getArtist()), strtolower($search)))) {
                $new_album[] = $album;
            }
        }
        $albums = $new_album;
    } 


    $filter = $_GET["filter"] ?? "";
    if ($filter === "year" || $filter === "artist") {
        usort($albums, function ($a, $b) use ($filter) {
            return $a->toArray()[$filter] <=> $b->toArray()[$filter];
        });
    }


?>


    <?php include "includes/header.php"; ?>

    <section>

        <form method="GET">
            <input type="text" name="search" value="<?php echo htmlspecialchars($search) ?>">
            <input type="submit" value="Search">

            <select name="filter">
                <option disabled selected value=""> Choose a filter </option>
                <option value="year" <?php if (($filter ?? "") == "year") echo "selected"; ?>> Year </option>
                <option value="artist" <?php if (($filter ?? "") == "artist") echo "selected"; ?>> Artist </option>
            </select>
        </form>

        <table>
            <tr>
                <th>title</th>
                <th>artist</th>
                <th>year</th>
                <th>duration</th>
            </tr>

            <?php
                foreach ($albums as $album) { ?>
                    <tr>
                        <td><?php echo $album->getTitle(); ?></td>
                        <td><?php echo $album->getArtist(); ?></td>
                        <td><?php echo $album->getYear(); ?></td>
                        <td><?php echo formatDuration($album->getDuration()); ?></td>
                    </tr>
                <?php } ?>

        </table>
    </section>

    
    <?php include "includes/footer.php"; ?>