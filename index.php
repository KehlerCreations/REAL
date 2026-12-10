<?php
$rätt_lösenord = "ABC123_";

session_start();

$namn = "";

if(isset($_SESSION["logged_in"])) {
    // Om vi är inloggade:
    $namn = $_SESSION["name"];
    echo "Välkommen $namn";
} else {
    // Om vi inte är inloggade:
    $namn = $_GET["name"];
    $inmatat_lösenord = $_GET["password"];

    if(isset($_GET["password"])) {
        if($inmatat_lösenord == $rätt_lösenord) {
            $_SESSION["logged_in"] = true;
            $_SESSION["name"] = $namn;
        } else {
            echo "Fel lösenord.";
        }
    } else {
        echo "Vänligen skriv ditt lösenord.";
    }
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
    <?php if(!isset($_SESSION["logged_in"])): ?>
        <form action="index.php" method="POST">
            <input type="text" name="username">
            <input type="password" name="password">
            <button type="submit">LOGGA IN</button>
        </form>
    <?php endif; ?>
</body>
</html>