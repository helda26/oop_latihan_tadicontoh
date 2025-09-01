<?php
    require_once('animal.php');
    class Frog extends Animal{
        public $property_legs = 4;
        public $cold_blooded ="no";

        public function Jump(){
            echo "Jump : Hop Hop";
        }
    }


?>