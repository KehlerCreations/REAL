<?php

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