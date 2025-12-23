<!-- Ajout de nouvelle entrée
Consigne :
Ajoutez une nouvelle clé "ville" avec la valeur "Paris" dans le tableau
$personne .
Affichez la phrase complète :
Alice Durand a 30 ans et habite à Paris. -->

<?php

$personne = [
    "nom"=> "Durand",
    "prenom" => "Alice",
    "age" => 28
];

$personne["age"] =30;
$personne["ville"] = "Paris" ;

echo $personne["nom"] . " " . $personne["prenom"] . " a " . $personne["age"] . " ans et habite à " . $personne["ville"];


?>