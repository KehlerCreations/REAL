<?php
$rätt_lösenord = "ABC123_";

session_start();

$inmatat_lösenord = $_GET["password"];
$namn = $_GET["name"];

if(isset($_SESSION["logged_in"])) {
    echo "Välkommen $namn";
} else {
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
    
</body>
</html>