<?php
    class Abonne extends Utilisateur{
        public function __construct($n, $p, $r){
            $this->user_name = strtolower($n);//toujours ecrire le nom de l'admin en majuscule
            $this->user_pass = $p;
            $this->user_region = $r;
        }

        public function setPrixAbo(){
            //on calcul un prix different selon le profile user
            if($this->user_region === 'sud'){
                return $this->prix_abo = parent::ABONNEMENT / 2;
            }else {
                return $this->prix_abo = parent::ABONNEMENT;
            }
        }
    }
