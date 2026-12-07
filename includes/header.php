<?php 


$color_mode = $_GET["mode"] ?? $_COOKIE["color_mode"] ?? "light";

if (isset($_GET["mode"])) {
    setcookie("color_mode", $color_mode);
}



?>



<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="./css/style.css">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My record collection</title>
</head>
<body class="body <?php echo htmlspecialchars($color_mode)?>">
    <header>
        <h1>My record collection</h1>
        <?php echo "Today is " . date("d-m-Y"); ?>
        <nav>
            <a href="index.php">Home</a>
            <a href="add.php">Add album</a>
            <a href="logout.php"> Logout</a>
        </nav>

        <form method="GET">
            <button name="mode" value="dark"> Dark </button>
            <button name="mode" value="light"> Light </button>
        </form>
    </header>
