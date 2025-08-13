<?php
    interface User{
        public const ABONNEMENT = 15;
        public function getNom();
        public function setPrixAbo();
        public function getPrixAbo();
        
    }

    class Adm implements User{
        protected $user_name;
        protected $user_pass;
        protected $user_region;
        protected $prix_abo;

        protected static $ban;
        //public const ABONNEMENT = 5;

        //surcharge du constructeur
        public function __construct($n, $p, $r){
            $this->user_name = strtoupper($n);//toujours ecrire le nom de l'admin en majuscule
            $this->user_pass = $p;
            $this->user_region = $r;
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
            echo $this->user_name;
        }

        public function getPrixAbo(){
            echo $this->prix_abo;
        }

        //redefinition de la fonction setPrixAbo()
        public function setPrixAbo(){
            //on calcul un prix different selon le profile user
            if($this->user_region === 'sud'){
                //return $this->prix_abo = self::ABONNEMENT / 2;//refernce a la constante abon d'ici
                return $this->prix_abo = User::ABONNEMENT / 6;
            }else {
                return $this->prix_abo = User::ABONNEMENT / 3;
            }
        }
    }

    class Abonn implements User{
        protected $user_name;
        protected $user_pass;
        protected $user_region;
        protected $prix_abo;

        public function __construct($n, $p, $r){
            $this->user_name = strtolower($n);//toujours ecrire le nom de l'admin en majuscule
            $this->user_pass = $p;
            $this->user_region = $r;
        }

        public function getPrixAbo(){
            echo $this->prix_abo;
        } 

        public function getNom(){
            echo $this->user_name;
        }

        public function setNom($new_user_name){
            $this->user_name = $new_user_name;
        }

        public function setPasse($new_user_pass){
            $this->user_pass = $new_user_pass;
        }

        public function setPrixAbo(){
            //on calcul un prix different selon le profile user
            if($this->user_region === 'sud'){
                return $this->prix_abo = User::ABONNEMENT / 2;
            }else {
                return $this->prix_abo = User::ABONNEMENT;
            }
        }

    }

    $pierre = new Adm('Pierre', 'abcdef', 'sud');
    $mathieu = new Adm('Math', '123456', 'nord');
    $flora = new Abonn('Flora', 'ggf332', 'Est');

    $pierre->setPrixAbo();
    $mathieu->setPrixAbo();
    $flora->setPrixAbo();

    $pierre->setBan('john');

    echo '<br>Prix de l\'abonnement pour ';
    $pierre->getNom();
    echo ' : ';
    $pierre->getPrixAbo();
    echo '<br>Prix de l\'abonnement pour ';
    $mathieu->getNom();
    echo ' : ';
    $mathieu->getPrixAbo();
    echo '<br>Prix de l\'abonnement pour ';
    $flora->getNom();
    echo ' : ';
    $flora->getPrixAbo();
