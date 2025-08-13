<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Manupilations de fichiers</h1>
    <?php 
        echo nl2br(file_get_contents('test.txt'));
        echo '<br><br>';
        
        echo '<pre>';
        print_r(file('test.txt'));
        echo '</pre>';
        echo '<br><br>';

        readfile('test.txt');

        //lecture des fichiers partie par partie
        $ressource = fopen('test.txt', 'rb');
        echo nl2br(fread($ressource, filesize('test.txt')));
        echo '<br><br><br>';
        $ressource2 = fopen('test.txt', 'rb');
        echo 'Premier appel : '.fgets($ressource2, 30).'<br>';//30premiers caracteres
        echo 'Deuxieme appel : '.fgets($ressource2).'<br>';//reste de la premiere ligne
        echo 'Troisieme appel : '.fgets($ressource2).'<br>';//deuxieme ligne du fichier

        echo '<br><br>';

        //lecture des fichiers caractere par caractere
        $ressource3 = fopen('test.txt', 'rb');
        echo 'Premier appel : '.fgetc($ressource3).'<br>';//premier caracteres
        echo 'Deuxieme appel : '.fgetc($ressource3).'<br>';//deuxieme caractere
        echo 'Troisieme appel : '.fgetc($ressource3).'<br>';//troisueme caractere
        echo '<br><br><br>';

        //chercher fin du file
        $ressource4 = fopen('test.txt', 'rb');
        $ligne = 0;
        while (!feof($ressource4)) {
            echo 'la ligne"'.$ligne.'"contient'.strlen($ligne).' caracteres <br>';
            $ligne++;
        }
    ?>
</body>
</html>
