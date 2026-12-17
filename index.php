<?php

// Klient -> Server -> Databas -> Server -> Klient

$conn = new mysqli("localhost", "elliot", "ABC123_", "store");

$sql = "INSERT INTO users (username, password)
VALUES ('test_1', '12345')";

$conn->query($sql);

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