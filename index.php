<?php

    require_once('animal.php');
    require_once('frog.php');
    require_once('ape.php');
    $animal = New Animal("Shaun");
    echo "Name : ".$animal->name ."<br>";
    echo "legs : ".$animal->property_legs ."<br>";
    echo "cold blooded : ".$animal->cold_blooded ."<br><br>";

    $frog = New Frog("buduk");
    echo "Name : ".$frog->name ."<br>";
    echo "legs : ".$frog->property_legs ."<br>";
    echo "cold blooded : ".$frog->cold_blooded ."<br>";
    echo $frog->Jump() . "<br><br>";

    $ape = New ape("kera sakti");
    echo "Name : ".$ape->name ."<br>";
    echo "legs : ".$ape->property_legs ."<br>";
    echo "cold blooded : ".$ape->cold_blooded ."<br>";
    echo $ape->yell();


?>