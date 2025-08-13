<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Programmation orientee objet</h1>
    <p><a href="exo_pratique.php">Exemple pratique</a></p>
    <p><a href="classes/utilisateur.interface.php">Exemple pratique Interface</a></p>
    <?php 
        // require 'classes/utilisateur.class.php';
        // require 'classes/admin.class.php';
        // require 'classes/abonne.class.php';

        //auto chargement des classes
        require 'classes/inventaire.trait.php';
        spl_autoload_register(function($classe){
            require 'classes/'.$classe.'.class.php';
        });

        $pierre = new Abonne('Pierre', 'abcdef', 'nord');
        $mathilde = new Abonne('Math', '123456', 'sud');
        $olivier = new Admin('Olivier', 'xx432j', 'sud');
        $flora = new Admin('Flora', '324rd1', 'est');



        $olivier->getNom();

        echo '----------------------------------------------------------------<br>';

        $olivier->setBan('Paul');
        $olivier->setBan('John');
        $flora->setBan('Thomas');

        echo $olivier->getBan().'<br>';
        echo $flora->getBan().'<br>';
        echo '----------------------------------------------------------------<br>';

        // $pierre -> setNom('Pierre');
        // $pierre -> setPasse('abcdef');
        // $mathilde -> setNom('Math');
        // $mathilde -> setPasse('123456');

        echo $pierre->getNom().'<br>';
        echo $mathilde->getNom().'<br>';
        echo $olivier->getNom2().'<br>';
        echo $flora->getNom2().'<br>';

        echo '----------------------------------------------------------------<br>';
        $pierre->setPrixAbo();
        $mathilde->setPrixAbo();
        $olivier->setPrixAbo();
        $flora->setPrixAbo();

        $u = 'Utilisateur';
        echo 'Valeur de ABONNEMENT dans Utilisateur : '.$u::ABONNEMENT.'<br>';
        echo 'Valeur de ABONNEMENT dans Admin : '.Admin::ABONNEMENT.'<br>';

        echo '<br>Prix de l\'abonnement pour ';
        $pierre->getNom();
        echo ' : ';
        $pierre->getPrixAbo();
        echo '<br>Prix de l\'abonnement pour ';
        $mathilde->getNom();
        echo ' : ';
        $mathilde->getPrixAbo();
        echo '<br>Prix de l\'abonnement pour ';
        $olivier->getNom();
        echo ' : ';
        $olivier->getPrixAbo();
        echo '<br>Prix de l\'abonnement pour ';
        $flora->getNom();
        echo ' : ';
        $flora->getPrixAbo();

        echo '<br>----------------------------------------------------------------<br>';
        echo 'autres<br>';
        $pierre->plusUn()->plusUn()->plusUn()->moinsUn();

        echo '<br>----------------------------------------------------------------<br>';
        echo 'autres<br>';
        echo 'Statut de admin : ';
        Admin::getStatut();
        $flora->getStatut();
        echo '<br>';
        echo 'Statut de user : ';
        Utilisateur::getStatut();

        echo '<br>----------------------------------------------------------------<br>';
        echo 'autres<br>';
        $yeti = new Produit('yeti', 6);

        $yeti->plusUno()->plusUno();

    ?>
</body>
</html>
