<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
        echo '<p>tbl1</p><br>';
        $prenoms = ['Mathieu', 'Pierre', 'Aline', 'Lorie'];
        $taille = count($prenoms);
        for ($i=0; $i < $taille; $i++) { 
            echo $prenoms[$i].', ';
        }
        echo '<br><br>';
        foreach ($prenoms as $valeurs) { 
            $resultat .=$valeurs.', ';
        }
        echo $resultat;

        echo '<p>tbl multi</p><br>';
        $suite = [
            [1, 2, 4, 8, 16],
            [1, 3, 9, 27, 81]
        ];
        $utilisateurs = [
            ['nom' => 'Mathilde', 'mail' => 'math@gmail.com'],
            ['nom' => 'Johnny', 'mail' =>'johnny@gmail.com'],
            ['nom' => 'Amandine', 'mail' => 'amandine@gmail.com'],
        ];
        $produits = [
            'Livre' => ['poids' => 200, 'quantite' => 10, 'prix' => 15],
            'Stickers' => ['poids' => 10, 'quantite' => 100, 'prix' => 1.5]
        ];
        foreach ($suite as $suitenb => $n) {
            echo 'Suite '.($suitenb + 1).' : ';
            foreach ($n as $ni => $nn) {
                echo $nn. ', ';
            }
            echo '<br><br>';
        }
        foreach ($utilisateurs as $nb => $infos) {
            echo 'User n°'.($nb + 1).' :<br>';
            foreach ($infos as $c => $v) {
                echo $c.' : '.$v.'<br>';
            }
            echo '<br>';
        }
        foreach ($produits as $clef => $produit) {
            echo 'Produit : '.$clef.'<br>';
            foreach ($produit as $caracteristique => $valeur) {
                echo $caracteristique.' : '.$valeur.'<br>';
            }
            echo '<br>';
        }
        echo 'Test sur nos tableaux<br>';
        echo '<pre>';
        print_r($produits);
        var_dump($produits);
        echo '</pre>';
    ?>
</body>
</html>
