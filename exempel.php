<?php

$amount = $_GET["amount"];
if($amount > 100) $amount = 100;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <ol>
        <?php for($i=0; $i<$amount; $i++): ?>
            <li>Hej</li>
        <?php endfor; ?>
    </ol>
</body>
</html>