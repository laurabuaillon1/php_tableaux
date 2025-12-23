<!--Exercice 3.1 – Liste de prénoms
Consigne :
Créez un tableau indexé $prenoms contenant cinq prénoms.
Affichez un message pour chacun sous la forme :
Bonjour, [prénom] !
-->

<?php

$prenoms = ["Laura","Chloé","Bastien","Katia","Stéphane"];

foreach($prenoms as $prenom){
    echo "bonjour" . " " . $prenom . "<br>";
}




?>