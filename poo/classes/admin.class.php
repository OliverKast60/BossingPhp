<?php
    class Admin extends Utilisateur{

        protected static $ban;
        //public const ABONNEMENT = 5;

        //surcharge du constructeur
        public function __construct($n, $p, $r){
            $this->user_name = strtoupper($n);//toujours ecrire le nom de l'admin en majuscule
            $this->user_pass = $p;
            $this->user_region = $r;
        }

        public static function statut(){
            echo 'Admin';
        }

        public function setBan(...$b){
            //$this->ban[] .= $b;//n'est pas une erreur
            foreach ($b as $banned) {
                self::$ban[] .= $banned;//n'est une erreur
            }
        }

        public function getBan(){
            echo 'Utilisateurs bannis : ';
            foreach (self::$ban as $valeur) {
                echo $valeur.', ';
            }
        }

        public function getNom2(){
            return $this->user_name;
        }

        //surcharge de la methode getNom() de la classe parent Utilisateur
        public function getNom(){
            parent::getNom();
            echo '(Depuis la classe etendue)<br>';
        }

        //redefinition de la fonction setPrixAbo()
        public function setPrixAbo(){
            //on calcul un prix different selon le profile user
            if($this->user_region === 'sud'){
                //return $this->prix_abo = self::ABONNEMENT / 2;//refernce a la constante abon d'ici
                return $this->prix_abo = parent::ABONNEMENT / 6;
            }else {
                return $this->prix_abo = parent::ABONNEMENT / 3;
            }
        }

        public function getPrixAbo(){
            echo $this->prix_abo;
        }


    }
