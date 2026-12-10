<?php

$inmatat_lösenord = $_GET["password"];
$rätt_lösenord = "ABC123_";

if($inmatat_lösenord == $rätt_lösenord) {
    // Loggar in användaren
    echo "Du har loggat in.";
} else {
    echo "Fel lösenord.";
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