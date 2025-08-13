<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
        echo '<h1>Titre principal</h1>';
        $prenom = 'Pierre';
        $x = 4;
        $y = 5;
        function bonjour($p){
            echo 'Bonjour a toi '.$p. '<br>';
        }
        for ($i=0; $i < 3; $i++) { 
            bonjour($prenom);
        }
        echo '<br>';
        for ($i=0; $i < 3; $i++) { 
            bonjour('Julienne');
        }
        function addition(int $chiffre1, int $chiffre2){
            echo $chiffre1.' + '.$chiffre2.' = '.($chiffre1 + $chiffre2).'<br>';
        }

        function diviser($n1,$n2): float{
            return $n1/$n2;
        }
        echo diviser(35, 2) . '<br>';

        addition($x, $y);
        addition(12, 6);
        echo '<br>';
        echo '<br>Fonctions ave plus d\'arguments';
        function salut(...$prenoms){
            foreach ($prenoms as $p) {
                echo '<br>Bonjour ' . $p;
            }
        }
        salut('John', 'Jeanne', 'Queen', 'Victor');

        echo '<br><p>Variable globale et locale</p>';
        $b = 10;
        function portee(){
            global $b;
            $a = 15;
            echo 'La valeur de $a local est : ' .$a. '<br>';
            echo 'La valeur de $b global est : ' .$b. '<br>';
            $b = $b + 5 + $a;
        }
        portee();
        echo '<br>$b vaut maintenant : ' .$b.'<br>';

        echo "Mot cle static pour conserver la derniere valeur de la variable d'une fonction <br>";
        function compteur(){
            static $k = 0;
            echo '$k vaut : '.$k.'<br>';
            $k++;
        }
        for ($i=0; $i < 5; $i++) { 
            compteur();
        }
    ?>
</body>
</html>
