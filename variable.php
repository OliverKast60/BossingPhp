<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Variables en php</h1>
    <?php 
        $prenom = "Pierre";
        $age = 28;

        echo "prenom = " . $prenom . "<br>";

        $prez = "Je m'appelle Pierre";
        $age = 28;
        $age2 = "28";
        $distance = 2.45;
        $vrai = true;

        echo "La variable \$vrai contient une valeur de type ". gettype($vrai) . "<br>";
        echo "La variable \$age contient une valeur de type ". gettype($age) . "<br>";
        echo "La variable \$distance contient une valeur de type ". gettype($distance);
        echo "<br>La variable \$age2 contient une valeur de type ". gettype($age2);
    ?>
    <p>Un paragraphe</p>
</body>
</html>
