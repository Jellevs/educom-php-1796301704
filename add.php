<?php

require_once "classes/Album.php";

session_start();


if (!isset($_SESSION["loggedIn"])) {
    header("Location: login.php");
    exit;
}


$fields = ["title", "artist", "year", "genre", "email"];
$errors = [];
$values = [];

$logError = "";

$formSuccess = false;


if ($_SERVER["REQUEST_METHOD"]  ==  "POST") {
    foreach ($fields as $field) {
        $value = trim($_POST[$field] ?? "") ;
        $values[$field] = $value;
        if (empty($value)) {
            $errors[$field] = "$field is required";
        }
    }

    $year = filter_var($values["year"], FILTER_VALIDATE_INT);
    if (!isset($errors["year"]) && ($year === false || $year < 1900 || $year > date("Y"))) {
        $errors["year"] = "Fill in a valid year";
    }

    $email = filter_var($values["email"], FILTER_VALIDATE_EMAIL);
    if (!isset($errors["email"]) && $email === false) {
        $errors["email"] = "Fill in a valid email address";
    }


    if ($_FILES["cover"]["error"] != 0) {
        $errors["cover"] = "Choose a cover image";
    } else {
        $type = mime_content_type($_FILES["cover"]["tmp_name"]);
        if (!($type == "image/jpeg" || $type == "image/png")) {
            $errors["cover"] = "File is of incorrect type";
        }
        if ($_FILES["cover"]["size"] > 2000000) {
            $errors["cover"] = "File is too large";
        }
    }



    $formSuccess = empty($errors);
    

    // If form filled in correctly -> add to database
    if ($formSuccess) {

        try {
            Album::writeLog($values["title"]);
        } catch (Exception $e) {
            $logError  = $e -> getMessage();
        }


        // Copy uploaded file to uploads folder
        move_uploaded_file($_FILES["cover"]["tmp_name"], "./uploads/" . time() . "-" . $_FILES["cover"]["name"]);
    }
}

?>

        <?php include "includes/header.php"; ?>

        <?php 
        if ($formSuccess) { ?>
            <p> Album added! </p>

            <?php 

            echo $logError;

            foreach ($values as $field => $value) {
                echo "$field: " . htmlspecialchars($value) . "<br>";
            } 
        
        ?> 
            

        <?php } else { ?> 
            <form action="add.php" method="post" enctype="multipart/form-data">
                Title: <input type="text" name="title" value="<?php echo htmlspecialchars($values["title"] ?? "")?>"> <?php echo $errors["title"] ?? ""?><br>
                Artist: <input type="text" name="artist" value="<?php echo htmlspecialchars($values["artist"] ?? "")?>"> <?php echo $errors["artist"] ?? ""?><br>
                Year: <input type="number" name="year" value="<?php echo htmlspecialchars($values["year"] ?? "")?>"> <?php echo $errors["year"] ?? ""?><br>
                Genre:
                <select name="genre">
                    <option disabled selected value=""> Choose a genre </option>
                    <option value="rock" <?php if (($values["genre"] ?? "") == "rock") echo "selected"; ?>> Rock </option>
                    <option value="pop" <?php if (($values["genre"] ?? "") == "pop") echo "selected"; ?>> Pop </option>
                </select> <?php echo $errors["genre"] ?? ""?><br>
                E-mail: <input type="email" name="email" value="<?php echo htmlspecialchars($values["email"] ?? "")?>"> <?php echo $errors["email"] ?? ""?><br>
                Cover: <input  type="file" name="cover"> <?php echo $errors["cover"] ?? ""?> <br> 

                <input type="submit">
            </form>
        <?php } ?> 
        
    

    <?php include "includes/footer.php"; ?>