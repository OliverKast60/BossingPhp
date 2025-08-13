<?php
    trait Inventaire{
        protected $nombre;

        public function plusUno(){
            $this->nombre++;
            echo $this->nombre.'<br>';
            return $this;
        }
    }

    