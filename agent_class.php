<?php

    class Agent {
        public $nom;
        public $vie;
        public $role;
        public $sexe;
        public $capacite;
        private $origine;

        public function __construct($nom, $vie, $role, $sexe, $capacite, $origine) {
            $this->nom = $nom;
            $this->vie = $vie;
            $this->role = $role;
            $this->sexe = $sexe;
            $this->capacite = $capacite;
            $this->origine = $origine;
        }

        public function Attaque(){
            return "J'attaque";
        }

        public function Defendre(){
            return "Je défends";
        }
    }

    class Duelliste extends Agent {

        public $degats;
    
        public function __construct($nom, $vie, $role, $sexe, $capacite, $origine, $degats) {
            parent::__construct($nom, $vie, $role, $sexe, $capacite, $origine);
            $this->degats = $degats;
        }
    
        public function attaquer(){
            return $this->nom . " attaque et inflige " . $this->degats . " dégâts.";
        }
    }

    class Sentinelle extends Agent {

        public $shield;
    
        public function __construct($nom, $vie, $role, $sexe, $capacite, $origine, $shield) {
            parent::__construct($nom, $vie, $role, $sexe, $capacite, $origine);
            $this->shield = $shield;
        }
    
        public function defendre(){
            return $this->nom . " active son bouclier de " . $this->shield . " points.";
        }
    }

    class Controleur extends Agent {

        public $zoneControl;
    
        public function __construct($nom, $vie, $role, $sexe, $capacite, $origine, $zoneControl) {
            parent::__construct($nom, $vie, $role, $sexe, $capacite, $origine);
            $this->zoneControl = $zoneControl;
        }
    
        public function attaquer(){
            return $this->nom . " contrôle une zone pendant " . $this->zoneControl . " secondes.";
        }
    
        public function bloquerZone(){
            return $this->nom . " bloque la zone avec une puissance de " . $this->zoneControl . ".";
        }
    }

    class Initiateur extends Agent {

        public $recon;
    
        public function __construct($nom, $vie, $role, $sexe, $capacite, $origine, $recon) {
            parent::__construct($nom, $vie, $role, $sexe, $capacite, $origine);
            $this->recon = $recon;
        }
    
        public function attaquer(){
            return $this->nom . " initie l'attaque avec un niveau de reconnaissance de " . $this->recon . ".";
        }
    
        public function reveler(){
            return $this->nom . " révèle les ennemis pendant " . $this->recon . " secondes.";
        }
    }