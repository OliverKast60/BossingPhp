<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
        echo '<h3>Manupiler les dates en php</h3><br>';
        echo 'Timestamp actuel : ' .time(). '<br>';
        echo 'Timestamp actuel (avec mktime()) : '.mktime(8, 30, 0, 1, 25, 2019).'<br>';
    ?>
</body>
</html>
