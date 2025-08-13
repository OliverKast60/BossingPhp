<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>boucle "While"</h1>
    <?php 
        $a = 0;
        while ($a <= 10) {
            echo '$a contient '.$a. '<br>';
            $a++;
        }

        echo "<h1>boucle \"do while\"</h1>";
        $x = 0;
        $y = 20;
        do {
            echo '$x = '.$x.'<br>';
            $x++;
        } while ($x <= 5);
        echo '<br>';
        do {
            echo '$y = '.$y.'<br>';
            $y++;
        } while ($y <= 5);

        echo "<h1>boucle \"For\"</h1>";
        for ($i=0; $i <= 5; $i++) { 
            echo '$i = '.$i.'<br>';
        }
    ?>
    
</body>
</html>
