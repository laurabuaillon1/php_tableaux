<!--Exercice 2.1 – Création et lecture
Consigne :
Créez un tableau associatif $personne avec les clés suivantes :
"nom" → "Durand"
"prenom" → "Alice"
"age" → 28
Affichez une phrase du type :
Alice Durand a 28 ans.
 -->

<?php

$personne = [
    "nom"=> "Durand",
    "prenom" => "Alice",
    "age" => 28
];

echo $personne["nom"] . " " .$personne["prenom"] . " a " .$personne["age"] . " ans. ";




?>
