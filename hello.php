<?php

$formations = [" Développement Web"," Réseaux "," Sécurité "," Base de données "];
for ($i=0; $i <3 ; $i++) { 
 echo $formations[$i] ."\n";
}
$utilisateur = [
"nom" => "AYARI",
"prenom" => "Asma",
"email" => "asma@email.com",
"formation" => "Développement Web"];
echo"nom ".$utilisateur['nom'] ."\n";
echo"prenom ".$utilisateur['prenom']."\n";
echo"email ".$utilisateur['email']."\n";
echo"formation ".$utilisateur['formation']."\n";

$formations = [
["nom" => "Développement Web", "duree" => "3 mois"],
["nom" => "Réseaux", "duree" => "2 mois"],
["nom" => "Sécurité", "duree" => "4 mois"]
];

foreach ($formations as $f) {
echo "Formation : " . $f["nom"] .
" - Durée : " . $f["duree"] . "\n";

}





?>

