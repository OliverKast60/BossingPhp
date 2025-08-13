<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Expresiions Regex</h1>
    <p><a href="regex_conc.php">En savoir plus sur les Regex</a></p>
    <?php 
        $marque = '/pierre/';//permet la recherche du mot 'pierre'
        $masque = '/r/';
        $chaine = 'Je suis Pierre Giraud un electronicien.';
        if (preg_match($masque, $chaine)) {//preg_match() renvoie 1 si l'expression est trouve et 0 dans le cas contraire
            //preg_match_all() renvoie le nombre de fois que l'expression a ete trouve dans la chaine
            echo 'Le caractere "r" a ete trouve '.preg_match_all($masque, $chaine).' fois dans "'.$chaine.'"<br>';
        }else {
            echo 'Aucun "r" dans "'.$chaine.'"<br>';
        }

        echo '<h2 style = "color : blue;">preg_filter() & preg_replace()</h2>';
        $masque2 = '/jour/';
        $masque3 = '/azerty/';
        $chaine2 = 'Bonjour, Je suis Pierre';

        $filter_res = preg_filter($masque2, 'soir', $chaine2);//dans chaine2 remplacer 'jour' par 'soir'
        echo 'Chaine transformee : '.$filter_res.'<br>Chaine de depart : '.$chaine2.'<br>';

        $replace_res = preg_replace($masque2, 'ne annee', $chaine2);//dans chaine2 remplacer 'jour' par 'ne annee'
        echo 'Chaine transformee : '.$replace_res.'<br>Chaine de depart : '.$chaine2.'<br>';

        $filter_res2 = preg_filter($masque3, 'soir', $chaine2);//dans chaine2 remplacer 'jour' par 'soir'
        $replace_res2 = preg_replace($masque3, 'soir', $chaine2);//dans chaine2 remplacer 'jour' par 'ne annee'
        echo 'Resultat preg_filter() : '.$filter_res2.'<br>Resultat preg_replace() : '.$replace_res2.'<br>';

        //\w : [a-zA-Z0-9_]
        //\W : [^a-zA-Z0-9_]
        //\d : [0-9]
        //\D : [^0-9] autre que chiffres
        //\s : caractere blanc (espace, retour a la ligne)
        //\S : autre que caractere blanc (espace, retour a la ligne)
        //\h : espace horizontal
        //\H : autre que espace horizontal
        //\v : espace vertical
        //\V : autre que espace vertical
        //. : tout autre caractere sauf le retour a la ligne \n
        //| : chercher une sequence ou une autre
        //^ : et se place a l'exterier des [], c'est pour ancrer et chercher le caractere en debut de la chaine
        //$ : et se place a l'exterier des [], c'est pour ancrer et chercher le caractere en fin de la chaine
        //+ : quantificateur de 1 ou plus
        //* : quantificateur de 0 ou plus
        

        $m1 = '/[\W]/';
        $m2 = '/[\d]/';
        $m3 = '/[\h]/';
        $m4 = '/[\w]/';
        $m5 = '/./';
        $m6 = '/[.]/';
        $m7 = '/er|re/';
        $c = 'Je suis Olivier, j\'ai 23 ans. Et vous c\'est Pierre ?';

        $m8 = '/^p/';//chercher p en debut de chaine
        $m9 = '/^p|^P/';//chercher p ou P en bebut de chaine
        $m10 = '/^[A-Z]/';//chercher une lettre magiscule en debut de chaine
        $m11 = '/\?$/';//chercher '?' en fin de chaine
        $m12 = '/^p\?$|^P\?$/';//chercher une chaine commencant par 'p' et finissant par '?'
        $m13 = '/pie/i';//recherche insensible a la casse

        echo 'Test sur cette phrase : <p style="font-weight:bold;">'.$c.'</p><br>';

        if (preg_match($m13, $c)) {
            echo'"pie" en MAJ ou min trouve dans la chaine<br>';
        }else {
            echo'"pie" en MAJ ou min non trouve dans la chaine <br>';
        }

        echo '<br>';

        if (preg_match($m8, $c)) {
            echo'"p" trouve en debut de chaine <br>';
        }else {
            echo'"p" non trouve en debut de chaine <br>';
        }
        if (preg_match($m9, $c)) {
            echo'"p" ou "P" trouve en debut de chaine <br>';
        }else {
            echo'"p" ou "P" non trouve en debut de chaine <br>';
        }
        if (preg_match($m10, $c)) {
            echo'La chaine commence par un majuscule de A - Z <br>';
        }else {
            echo'La chaine ne commence pas par un majuscule de A - Z <br>';
        }
        if (preg_match($m11, $c)) {
            echo'"?" trouve en fin de chaine <br>';
        }else {
            echo'"?" non trouve en fin de chaine <br>';
        }
        if (preg_match($m12, $c)) {
            echo'La chaine est "p?" ou "P?" <br>';
        }else {
            echo'La chaine n\'est pas "p?" ou "P?" <br>';
        }

        preg_match_all($m1, $c, $tb1);
        preg_match_all($m2, $c, $tb2);
        preg_match_all($m4, $c, $tb3);
        preg_match_all($m5, $c, $tb4);
        preg_match_all($m6, $c, $tb5);
        preg_match_all($m7, $c, $tb6);
        $espaces = preg_match_all($m3, $c);
        echo '<pre>';
        print_r($tb1);
        echo '<br>';
        print_r($tb2);
        echo '<br>';
        print_r($tb3);
        echo '<br>';
        print_r($tb4);
        echo '<br>';
        print_r($tb5);
        echo '<br>';
        print_r($tb6);
        echo '</pre><br>';
        echo 'Ma chaine comprend '.$espaces.' espaces horizontaux.';
    ?>
</body>
</html>
