<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../inclure/cours.css">
    <title>Document</title>
</head>
<body>
    <a href="exo_pratique.php">Exercice pratique</a>
    <?php 
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "pdodb";

        try {
            $dbco = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $dbco->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            //$sql = "CREATE DATABASE pdodb"; //Creer une bdd
            //creer une table Clients

           /* $sql = "CREATE TABLE Clients(
                Id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                Nom VARCHAR(30) NOT NULL,
                Prenom VARCHAR(30) NOT NULL,
                Adresse VARCHAR(70) NOT NULL,
                Ville VARCHAR(30) NOT NULL,
                Codepostal INT UNSIGNED NOT NULL,
                Pays VARCHAR(30) NOT NULL,
                Mail VARCHAR(50) NOT NULL,
                DateInscription TIMESTAMP,
                UNIQUE (Mail)
            )";*/

            //inserer une donnee dans la table  Clients

            // $dbco->beginTransaction();

            // $sql = "INSERT INTO Clients(Nom, Prenom, Adresse, Ville, Codepostal, Pays, Mail) VALUES('Erla','Katsumi', 'Av des croisieres', 'Burg', 29302, 'Japon', 'erla.kats@gmail.com')";

            // $dbco->exec($sql);

            // $sql2 = "INSERT INTO Clients(Nom, Prenom, Adresse, Ville, Codepostal, Pays, Mail) VALUES('Doe','Johnny', 'Rue de Lys', 'Nantes', 44098, 'France', 'doejohn@gmail.com')";

            // $dbco->exec($sql2);

            // $sql3 = "INSERT INTO Clients(Nom, Prenom, Adresse, Ville, Codepostal, Pays, Mail) VALUES('Alan','Walker', 'Old street 23', 'Stoke city', 33000, 'RDC', 'alan.walker@gmail.com')";

            // $dbco->exec($sql3);

            // $dbco->commit();

            // echo 'Clients bien enregistres dans la bdd !';

           /* $nom = "Flora";
            $prenom = "Dechand";
            $adresse = "Rue des moulins";
            $ville = "Marseille";
            $cp = 13001;
            $pays = 'France';
            $mail = 'floradec@gmail.com';

            $sth = $dbco->prepare(
                "INSERT INTO Clients(Nom, Prenom, Adresse, Ville, Codepostal, Pays, Mail) VALUES(:nom,:prenom,:adresse,:ville,:cp,:pays, :mail)"
            );
            $sth->execute(array(
                ':nom' => $nom,
                ':prenom' =>$prenom,
                ':adresse' =>$adresse,
                ':ville' => $ville,
                ':cp' => $cp,
                ':pays' => $pays,
                ':mail' => $mail
            ));*/

            /*$sql = "CREATE TABLE Users(
                Id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                Prenom VARCHAR(30) NOT NULL,
                Nom VARCHAR(30) NOT NULL,
                Mail VARCHAR(50) NOT NULL
            )";
            $dbco->exec($sql);

            */
            
/*
            $sth = $dbco->prepare("INSERT INTO Users (Prenom, Nom, Mail) VALUES (:prenom, :nom, :mail)");
            $sth->bindParam(':prenom', $prenom);
            $sth->bindParam(':nom', $nom);
            $sth->bindParam(':mail', $mail); 

            $prenom = "Pierre";
            $nom = "Rigaud";
            $mail = "prgd@gmail.com";
            $sth->execute();

            */
            /*
            $prenom = "Victor";
            $nom = "Durand";
            $mail = "vd@gmail.com";
            $sth->execute();
            $prenom = "Julia";
            $nom = "Pembeche";
            $mail = "juliapembeche@gmail.com";
            $sth->execute();

            echo "Entree en bd reussie";*/

           /* $sth = $dbco->prepare("UPDATE Users SET mail='v.durand@gmail.com' WHERE id = 2");
            $sth->execute();

            $count = $sth->rowCount();
            print('Mise a jour de '.$count.' entree(s)');*/

            // $sql = "ALTER TABLE Users ADD DateInscription TIMESTAMP";
            // $dbco->exec($sql);
            // echo 'Colonne ajoutee';

            $sql = "CREATE TABLE form1(
                Id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                prenom TEXT,
                mail TEXT,
                age INT,
                sexe TEXT,
                pays TEXT
            )";
            $dbco->exec($sql);

            //$sth = $dbco->prepare("SELECT prenom, mail FROM Users LIMIT 2 OFFSET 1");
            //$sth = $dbco->prepare("SELECT * FROM Users");
            //$sth = $dbco->prepare("SELECT DISTINCT prenom FROM Users");
            //$sth = $dbco->prepare("SELECT prenom, nom FROM Users ORDER BY prenom ASC, nom DESC");
           // $sth = $dbco->prepare("SELECT prenom, nom, mail FROM Users WHERE prenom = 'Pierre' AND nom = 'Giraud'");
           //$sth = $dbco->prepare("SELECT prenom, nom, mail FROM Users WHERE prenom = 'Pierre' OR nom = 'Pembeche'");
           //$sth = $dbco->prepare("SELECT prenom, nom, mail FROM Users WHERE NOT prenom = 'Pierre'");
            //$sth = $dbco->prepare("SELECT prenom, mail FROM Users WHERE nom LIKE '%r%'");
            //$sth = $dbco->prepare("SELECT MIN(age) FROM Users");
            //$sth = $dbco->prepare("SELECT COUNT(age) FROM Users WHERE age > 30");
            //$sth = $dbco->prepare("SELECT AVG(age) FROM Users");
            //$sth = $dbco->prepare("SELECT SUM(age) FROM Users");
            //$sth = $dbco->prepare("SELECT UCASE(prenom) FROM Users");
            $sth = $dbco->prepare("SELECT prenom, LENGTH(prenom) FROM Users LIMIT 5 OFFSET 1");
            $sth->execute();
            $resultat = $sth->fetchAll(PDO::FETCH_ASSOC);
            echo '<pre>';
            print_r($resultat);
            echo '</pre>';

        } catch (PDOException $e) {
            //$dbco->rollBack();
            echo "Erreur : ".$e->getMessage();
        }
        //mettre tout ces codes en index.php
    ?>
</body>
</html>

