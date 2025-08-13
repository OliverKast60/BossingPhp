<?php 
    //on cree deux cookies
    setcookie('user_id', '1234');
    setcookie('user_pref', 'dark_theme', time()+3600*24, '/','', true, true);

    //on modifie la valeur du cookie 1
    setcookie('user_id', '5678');

    //on supprimme le cookie user_pref
    setcookie('user_pref','',time()-3600, '/','', false, false);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>variable supr globale "$_COOKIE"</h1>
    <?php 
        if (isset($_COOKIE['user_id'])) {
            echo '<br>Votre ID de session est le '.$_COOKIE['user_id'];
        }
        if (isset($_COOKIE['user_pref'])) {
            echo '<br>Votre theme prefere est '.$_COOKIE['user_pref'];
        }else {
            echo '<br>Pas de theme prefere defini';
        }
    ?>
    <p>Paragraphe</p>
</body>
</html>
