<?php
session_start();
$correctPassword = "ABC123_";

$message = "";

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    if($password == $correctPassword) { // Logga in.
        $_SESSION["logged_in"] = true;
        $_SESSION["username"] = $username;
        $message = "Du loggade in.";
    } else { // Om lösenordet är fel.
        $message = "Fel lösenord.";
    }
}

if(isset($_SESSION["logged_in"])) {
    $username = $_SESSION["username"];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php if(isset($_SESSION["logged_in"])): ?>
        <h1>
            Välkommen, <?php echo $username; ?>
        </h1>
        <a href="logout.php">Logga ut</a>
    <?php endif; ?>

    <?php if(!isset($_SESSION["logged_in"])): ?>
        <form action="index.php" method="POST">
            <input type="text" name="username">
            <input type="password" name="password">
            <button type="submit">LOGGA IN</button>
        </form>
    <?php endif; ?>

    <?php echo $message; ?>
</body>
</html>