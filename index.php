<?php

$index = $_GET["index"];
$name = $_GET["name"];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>
        <?php echo "hej $name, du har valt index nr $index"; ?>
    </p>
</body>
</html>