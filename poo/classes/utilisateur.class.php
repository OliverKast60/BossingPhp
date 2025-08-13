<?php
    abstract class Utilisateur{
        use Inventaire;
        protected $user_name;
        protected $user_pass;
        protected $user_region;
        protected $prix_abo;
        protected $x = 0;
        public const ABONNEMENT = 15;

        // public function __construct($n, $p, $r){
        //     $this -> user_name = $n;
        //     $this -> user_pass = $p;
        //     $this -> user_region = $r;
        // }

        public function __destruct() {
            //du code
        }

        //methode abstraite
        abstract public function setPrixAbo();

        // public function setPrixAbo(){
        //     //on calcul un prix different selon le profile user
        //     if($this->user_region === 'sud'){
        //         return $this->prix_abo = self::ABONNEMENT / 2;
        //     }else {
        //         return $this->prix_abo = self::ABONNEMENT;
        //     }
        // }

        public static function getStatut() {
            static::statut();
        }

        public static function statut(){
            echo 'Utilisateur';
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

        public function plusUn(){
            $this->x++;
            echo '$x vaut '.$this->x. '<br>';
            return $this;
        }

        public function moinsUn(){
            $this->x--;
            echo '$x vaut '.$this->x. '<br>';
            return $this;
        }


    }
