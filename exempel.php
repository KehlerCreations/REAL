<?php
$namn = $_GET["name"];
$ålder = $_GET["age"];



// $_GET är en Associative Array (Key-value pairs)

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Välkommen <?php echo $namn; ?>.</h1>
    <h1>Du är <?php echo $ålder; ?> år gammal.</h1>
    <?php if($ålder > 50): ?>
        <p>Oj så gammal du är :O</p>
        <p>Oj så gammal du är :O</p>
        <p>Oj så gammal du är :O</p>
        <p>Oj så gammal du är :O</p>
    <?php endif; ?>
    <?php if($ålder <= 50): ?>
        <p>Oj så ung du är :O</p>
        <p>Oj så ung du är :O</p>
        <p>Oj så ung du är :O</p>
        <p>Oj så ung du är :O</p>
    <?php endif; ?>
</body>
</html>