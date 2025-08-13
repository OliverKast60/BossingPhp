<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>comparer un mot de passe ideal</h2>
    <form action="regex_conc.php" method="post">
        <label for="pass">Choisissez un mot de passe.</label>
        <input type="password" name="pass" id="pass">
        <br>
        <p>Note : Le mot de passe doit posseder au moins 8 caracteres dont au moins une majuscule, un chiffre et un caractere special</p>
        <br>
        <input type="submit" value="Envoyer">
    </form>
    <?php
        $m = '/^\S*(?=\S{8,})(?=\S*[A-Z])(?=\S*[\d])(?=\S*[\W])\S*$/';
        if (isset($_POST['pass'])) {
            if (preg_match($m, $_POST['pass'])) {
                echo '<script>alert("Le mot de pass est ideal.")</script><br>';
            }else {
                echo '<script>alert("Le mot de pass n\'est pas ideal.")</script><br>';
            }
        }
    ?>
</body>
</html>
