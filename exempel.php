<?php
session_start();

$_SESSION["list"] = [
    1, 2, 3, 4
];




?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <ul>
        <?php for($i=0; $i<$_SESSION["list"]->count; $i++): ?>
            <li><?php echo $_SESSION["list"][$i]; ?></li>
        <?php endfor; ?>
    </ul>
</body>
</html>