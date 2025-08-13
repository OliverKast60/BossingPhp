<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
        echo '<h2>Consantes avec "define()"</h2><br>';
        define('DIX', 10);
        echo 'La constante DIX vaut : '.DIX.'<br>';

        echo '<h2>Constantes predefinies en php</h2><br>';
        echo 'Numero de la ligne : '.__LINE__.'<br>';//ligne de code ou on appelle la constante
        echo 'Chemin complet du fichier : '.__FILE__.'<br>';//chemin d'acces complet du fichier
        echo 'Numero de la ligne : '.__LINE__.'<br>';//ligne de code ou on appelle la constante
        echo 'Dossier contenant le fichier : '.__DIR__.'<br>';//dosssier parent du fichier

        //fonction ou on appelle la constante
        function tester(){
            echo 'Constante appellee depuis la fonction : '.__FUNCTION__.'<br>';//fontion de la consatnte
        }
        tester();
    ?>
</body>
</html>
