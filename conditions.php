<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php 
        $x = 4;
        $y = 3;
        if (($x <= 1) == false) {
            echo "<br>$x est superieur a 1";
        }elseif ($x == 1) {
            echo "<br>$x est egal a 1";
        } else {
            echo "<br>$x est inferieur a 1";
        }
        if (($x != $y) == false) {
            echo "<br>$x et $y sont egaux";
        }elseif ($x < $y) {
            echo "<br>$x est inferieur a $y ";
        }elseif ($x > $y) {
            echo "<br>$x est superieur a $y ";
        } else {
            echo "<br>$x et $y sont incomparables";
        }
    
        echo "<p>Operateur ternaire</p>";
    
        $z = 4;
        echo $z >= 0 ? "$z est positif" : "$z est negatif";
    
        echo "<p>Case</p>";
    
        $a = 9;
        switch ($a) {
            case 0:
                echo "$a = 0";
                break;
            case 1:
                echo "$a = 1";
                break;
            case 2:
                echo "$a = 2";
                break;
            case 3:
                echo "$a = 3";
                break;
            default:
                echo "$a n'est pas compris entre 0  et 3";
                break;
        }
    ?>
</body>

</html>