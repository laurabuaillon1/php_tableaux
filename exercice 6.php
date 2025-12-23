<!-- Boucle sur tableau associatif
Consigne :
Parcourez le tableau $personne avec une boucle foreach .
Affichez chaque paire clé/valeur sous la forme :
nom : Durand , etc.
 -->

<?php

$personne = [
    "nom"=> "Durand",
    "prenom" => "Alice",
    "age" => 28
];

foreach($personne as $cle => $valeur){
    echo $cle . " : " . $valeur . "<br>";
}



?>