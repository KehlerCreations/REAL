<?php

// Klient -> Server -> Databas -> Server -> Klient

$conn = new mysqli("localhost", "elliot",
"ABC123_", "store");

if($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    
    $sql = "INSERT INTO users (username, password)
    VALUES ('$username', '$password')";
    
    $conn->query($sql);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="index.php" method="POST">
        <input type="text" name="username" placeholder="username">
        <input type="password" name="password" placeholder="password">
        <button type="submit">REGISTER</button>
    </form>
</body>
</html>