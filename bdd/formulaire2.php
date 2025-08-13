<?php 

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pdodb";

$prenom = $_POST["prenom"];
$mail = $_POST["mail"];
$age = $_POST["age"];
$sexe = $_POST["sexe"];
$pays = $_POST["pays"];

try {
    $dbco = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $dbco->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $sth = $dbco->prepare("INSERT INTO form1 (prenom, mail, age, sexe, pays) VALUES (:prenom, :mail, :age, :sexe, :pays)");
    $sth->bindParam(':prenom', $prenom);
    $sth->bindParam(':mail', $mail);
    $sth->bindParam(':age', $age);
    $sth->bindParam(':sexe', $sexe);
    $sth->bindParam(':pays', $pays);
    $sth->execute();

    header("Location:form-merci.html");
} catch (PDOException $e) {
    //$dbco->rollBack();
    echo "Impossible de traiter les donnees. Erreur : ".$e->getMessage();
}
