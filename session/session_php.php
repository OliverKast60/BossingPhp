<?php 
    //demarrer une session
    session_start();
    //recuper l'id de la session
    $id_session = session_id();
    $_SESSION['prenom'] = 'Pierre';
    $_SESSION['age'] = 29;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>variable superglobale "$_SESSION"</h1>
    <?php 
        if ($id_session) {
            echo 'ID de session : <br>'.$id_session.'<br>';
        }
        echo '<br><br>';
        if (isset($_COOKIE['PHPSESSID'])) {
            echo 'ID de session : <br>'.$_COOKIE['PHPSESSID'];
        }
        if (isset($_SESSION['age'])) {
            echo 'Tu as '.$_SESSION['age']. ' ans<br>';
            unset($_SESSION['age']);//destruction de la session avec unset
        }
        //on detruit les donnees de session
        session_destroy();
        //tests
        echo 'Contenu de $_SESSION[\'age\'] : '.$_SESSION['age']. '<br>';
        echo 'Contenu de $_SESSION[\'prenom\'] : '.$_SESSION['prenom']. '<br>';
    ?>
    <div><a href="session.php">Verifier session</a></div>
</body>
</html>
