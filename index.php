<?php

$message = "";

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    if($password == $correctPassword) {
        $_SESSION["logged_in"] = true;
        $_SESSION["username"] = $username;
        $message = "Du loggade in.";
    } else {
        $message = "Fel lösenord.";
    }
}

if(isset($_SESSION["logged_in"])) {
    $username = $_SESSION["username"];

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