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
    <nav>
        <ul>
            <li><a href="?user=1">Användare 1</a></li>
            <li><a href="?user=2">Användare 2</a></li>
        </ul>
    </nav>
    <?php echo "Önskelista för användare $user:" ?>
    <ol>
        <?php if($user == 1):?>
            <li>Bok</li>
            <li>Tandkräm</li>
            <li>Banan</li>
        <?php elseif($user == 2):?>
            <li>Bil</li>
            <li>Dator</li>
            <li>Fjäder</li>
        <?php else:?>
            <li>Listan är tom.</li>
        <?php endif; ?>
    </ol>

    

</body>
</html>