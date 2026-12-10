<?php

$inmatat_lösenord = $_GET["password"]; // Användarens inmatning.
$rätt_lösenord = "ABC123_"; // Definierar rätt lösenord.

if(isset($_GET["password"])) { // Ser om "password"-nyckeln är definierad.
    if($inmatat_lösenord == $rätt_lösenord) { // Jämför variablerna
        echo "Du har loggat in."; // Berättar att användaren har loggat in.
    } else {
        echo "Fel lösenord."; // Berättar att lösenordet är fel.
    }
} else {
    echo "Vänligen skriv ditt lösenord.";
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