<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="exo_pratique.php" method="post">
        <label for="nom">Nom d'utilisateur</label>
        <input type="text" name="nom" id="nom"><br>
        <label for="region">Region d'utilisateur</label>
        <input type="text" name="region" id="region"><br>
        <label for="pass">Choisissez un mot de passe.</label>
        <input type="password" name="pass" id="pass">
        <br>
        <p>Note : Le mot de passe doit posseder au moins 8 caracteres dont au moins une majuscule, un chiffre et un caractere special</p>
        <br>
        <input type="submit" value="Envoyer">
    </form>
    <?php 
        require 'classes/utilisateur.class.php';
        //+ verifier les donnees avec les regex
        //+ stocker les donnees en bdd
        //$pierre = new Utilisateur($_POST['nom'], $_POST['pass'], $_POST['region']);
        $pierre->setPrixAbo();
        echo $pierre->getNom().'<br>';
        echo $pierre->getPrixAbo().'<br>';
    ?>
</body>
</html>
