<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>BDD MySql</h1>
    <?php 
        $servername = "localhost";
        $username = "root";
        $password = "";

        //on cree la connexion
        // $conn = new mysqli($servername, $username, $password);

        // //on verifie la connexion
        // if($conn->connect_error){
        //     die("Erreur : ".$conn->connect_error);
        // }
        // echo "Connexion reussie";

        //avec pdo
        try {
            //code...
            $conn = new PDO("mysql:host=$servername;dbname=bddtest", $username, $password);
            //mode d'erreur
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            echo "Connexion reussie";
        } catch (PDOException $e) {
            //throw $th;
            echo "Erreur : ".$e->getMessage();
        }

        //ferme la connexion
        $conn = null;
        echo "<br>Connexion fermee";

        
    ?>
    <a href="index_creer_bdd.php">Creer une bdd</a>
</body>
</html>
