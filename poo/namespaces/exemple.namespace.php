<?php 
    namespace Exemple{
        class Utilisateur{

        }
        const VILLE = 'Toulon';
        function bonjour(){ echo 'Bonjour<br>';};
        $cp = 83000;

        bonsoir();

        bonjour();
        sous\bonjour();
        \exemple\sous\bonjour();
    }

    namespace{
        function bonsoir(){
            echo 'Bonsoir !';
        }
    }
