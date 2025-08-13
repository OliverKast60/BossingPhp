<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Names spaces , filter et errors</h1>
    <?php 
        //include 'namespaces/exemple.namespace.php';
    ?>
    <h1>Filtre des IP et eMails et url</h1>
    <form action="namespace.php" method="post">
        <label for="ip">Entrez une adresse IP :</label>
        <input type="text" name="ip" id="ip"><br>

        <label for="mail">Entrez une adresse mail :</label>
        <input type="email" name="mail" id="mail"><br>

        <label for="url">Entrez une URL :</label>
        <input type="url" name="url" id="url"><br>

        <input type="submit" value="Envoyer">
    </form>
    <?php 
        if (isset($_POST['ip'])) {
            if(filter_input(INPUT_POST, 'ip', FILTER_VALIDATE_IP)){
                echo $_POST['ip']. ' ressemble a une IP valide <br>';
            }else{
                echo $_POST['ip']. ' ressemble pas a une IP valide <br>';
            }
        }
        if (isset($_POST['mail'])) {
            $m = filter_input(INPUT_POST, 'mail', FILTER_SANITIZE_EMAIL);
                echo 'Valeur retenue : '.$m.'<br> Valeur originale : '.$_POST['mail'].'<br>';
            if(filter_var($m, FILTER_VALIDATE_EMAIL)){
                echo $m. ' ressemble a une adresse mail valide <br>';
            }else{
                echo $m. ' ressemble pas a une adresse mail valide <br>';
            }
        }
        if (isset($_POST['url'])) {
            $url = filter_input(INPUT_POST, 'url', FILTER_SANITIZE_URL);
                echo 'Valeur retenue : '.$url.'<br> Valeur originale : '.$_POST['url'].'<br>';
            if(filter_var($url, FILTER_VALIDATE_URL)){
                echo $url. ' ressemble a une URL valide <br>';
            }else{
                echo $url. ' ressemble pas a une URL valide <br>';
            }
        }
    ?>
</body>
</html>
