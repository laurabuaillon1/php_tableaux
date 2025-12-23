<!--Exercice 2.3 – Modification de valeur
Consigne :
Modifiez la valeur de l’âge dans le tableau $personne et remplacez-la par 30.
Affichez de nouveau toutes les données.
-->

<?php

$personne = [
    "nom"=> "Durand",
    "prenom" => "Alice",
    "age" => 28
];

$personne["age"] =30;

foreach($personne as $cle => $valeur){
    echo $cle . " : " . $valeur . "<br>";
}


?>