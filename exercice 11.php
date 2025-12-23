<!-- Déboguer un tableau
Consigne :
Créez un tableau $livre contenant :
"titre" : "1984"
"auteur" : "George Orwell"
"annee" : 1949
Exercices PHP – Tableaux (indexés et associatifs) 3
Utilisez la fonction var_dump() pour afficher toutes les informations du
tableau.
Pour formater un tableau affiché avec
var_dump() :
echo "<pre>";
var_dump($monTableau);
echo "</pre>";-->

<?php 

$livre =[
    "titre" => "1984",
    "auteur" => "George Orwell",
    "annee" => 1949
];

function afficherInformations($livre) {
    
echo "<pre>";
var_dump($livre);
echo "</pre>";

}

afficherInformations($livre);






?>