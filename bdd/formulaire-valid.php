<?php 
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "pdodb";
    
    $prenom = valid_donnees($_POST["prenom"]);
    $mail = valid_donnees($_POST["mail"]);
    $age = valid_donnees($_POST["age"]);
    $sexe = valid_donnees($_POST["sexe"]);
    $pays = valid_donnees($_POST["pays"]);

    function valid_donnees($donnees){
        $donnees = trim($donnees);
        $donnees = stripslashes($donnees);
        $donnees = htmlspecialchars($donnees);
        return $donnees;
    }

    if (!empty($prenom) && strlen($prenom) <= 20 && preg_match("^[A-Za-z '-]+$",$prenom) && !empty($mail) && filter_var($mail, FILTER_VALIDATE_EMAIL)) {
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
        } catch (\Throwable $th) {
            //throw $th;
        }
    }else{
        header("Location:formulaire.html");
    }
