<?php 

session_start();

$saved_username = "123";
$saved_password = "123";

$username = "";
$loginErr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    if ($username == $saved_username && $password == $saved_password) {
        $_SESSION["loggedIn"] = true;
        header("Location: add.php");
        exit;
    } else {
        $loginErr = "Username and/or password is incorrect";
    }
}

?>

<?php include "includes/header.php"; ?>

<form method="post">

    Username: <input type="text" name="username" value="<?php echo htmlspecialchars($username)?>"> <br>
    Password: <input type="password" name="password"> <?php echo $loginErr ?? ""?><br>

    <input type="submit">


</form>




<?php include "includes/footer.php"; ?>