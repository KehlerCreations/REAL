<?php
session_start();

if($isset($_GET["input"])) {
    $input = $_GET["input"];
    array_push($_SESSION["list"], $input);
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
    <ul>
        <?php for($i=0; $i<count($_SESSION["list"]); $i++): ?>
            <li><?php echo $_SESSION["list"][$i]; ?></li>
        <?php endfor; ?>
    </ul>
</body>
</html>