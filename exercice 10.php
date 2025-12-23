<!--Afficher une fiche utilisateur
Consigne :
Créez un tableau associatif $utilisateur avec les clés "nom" , "prenom" , "email" ,
"age" .
Affichez chaque information dans un paragraphe séparé.-->

<?php

$utilisateur = [
    "nom" => "Laura",
    "prenom" => "Buaillon",
    "email" => "blabla@laposte.net",
    "age" => 29
];

foreach($utilisateur as $cle => $valeur){
    echo "<p>" . $cle . "<p>";
}



?>