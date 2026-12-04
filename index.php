<?php

$user = $_GET["user"];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php echo "Önskelista för användare $user:" ?>
    <ol>
        <?php if($user === 1):?>
            <li>Bok</li>
            <li>Tandkräm</li>
            <li>Banan</li>
        <?php elseif($user === 2):?>
            <li>Bil</li>
            <li>Dator</li>
            <li>Fjäder</li>
        <?php else:?>
            <li>Listan är tom.</li>
        <?php endif; ?>
    </ol>

    

</body>
</html>