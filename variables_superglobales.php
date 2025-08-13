<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
        echo '<h3>Variable super globale "$GLOBALS"</h3><br>';
        $prenom =  'Pierre';
        $nom = 'Giraud';
        $age = 28;
        function prez(){
            $mail = 'pierregiraug@gmail.com';
            global $prenom, $nom, $age;
            echo 'Je suis '.$prenom.' '.$nom.', j\'ai '.$age.' ans.<br>
            Mon adresse mail est : ' .$mail;
        }
        function prez2(){
            $mail = 'pierregiraug@gmail.com';
            echo 'Je suis '.$GLOBALS['prenom'].' '.$GLOBALS['nom'].', j\'ai '.$GLOBALS['age'].' ans.<br>
            Mon adresse mail est : ' .$mail;
        }
        prez();
        echo '<br><br>';
        prez2();
        echo '<br><br>';
        echo '<pre>';
        //print_r($GLOBALS);
        //var_dump($GLOBALS);
        echo '</pre>';

        echo '<h3>Variable super globale "$_SERVER"</h3><br>';
        echo $_SERVER['PHP_SELF'].'<br>'; //nom du fichier contenant le script
        echo $_SERVER['SERVER_NAME'].'<br>';//nom du serveur qui heberge le fichier
        echo $_SERVER['SERVER_ADDR'].'<br>';//adresse ip du serveur
        echo $_SERVER['REMOTE_ADDR'].'<br>';//adresse ip du visiteur
        //echo $_SERVER['HTTPS'].'<br>';//valeur non vide si on est en https
        echo $_SERVER['REQUEST_TIME'].'<br>';//temps unix du debut de la requette

        echo '<br><br>';
        echo '<h3>Variable super globale "$_ENV"</h3><br>';
        //echo $_ENV['USER']. 'execute actuellement ce script';

        echo '<br><br>';
        echo '<h3>Variable super globale "$_POST & $_GET"</h3><br>';
        if (isset($_POST['prenom'])) {
            echo 'Bonjour, tu t\'appelles '. $_POST['prenom'];
        }
    ?>
    <form action="variables_superglobales.php" method="post">
        <label for="Prenom">Entrez votre prenom</label>
        <input type="text" name="prenom" id="prenom">
        <input type="submit" value="Envoyer">
    </form>
</body>
</html>
