<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>Dans le form precedant, vous avez fourni les infos : </p>
    <?php 
        echo 'Prenom : '.$_POST["prenom"].'<br>';
        echo 'Email : '.$_POST["mail"].'<br>';
        echo 'Age : '.$_POST["age"].'<br>';
        echo 'Sexe : '.$_POST["sexe"].'<br>';
        echo 'Pays : '.$_POST["pays"].'<br>';
    ?>
</body>
</html>
