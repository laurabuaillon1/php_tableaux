<!-- Exercice 1.3 – Ajout d’éléments
Consigne :
Ajoutez deux nouveaux fruits à la fin du tableau $fruits à l'aide de la syntaxe
[] = .
Affichez de nouveau tout le tableau avec une boucle.-->

<?php

$fruits = ["pomme", "banane", "orange"];
$fruits[]= "fraise";
$fruits[]= "kiwi";

foreach ($fruits as $fruit) {
    echo $fruit . "<br>";
}


?>