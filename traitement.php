<?php

$conn = mysqli_connect("localhost","root","","gestionn_formations");

if(!$conn){
    die("Erreur connexion");
}

/* récupérer les données */

$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$email = $_POST['email'];
$domaine = $_POST['domaine'];
$niveau = $_POST['niveau'];
$bio = $_POST['bio'];

/* requête insertion */

$sql = "INSERT INTO profils
(nom,prenom,email,domaine,niveau,bio)

VALUES
('$nom','$prenom','$email','$domaine','$niveau','$bio')";

/* exécution */

if(mysqli_query($conn,$sql)){

    echo "
    <h2>Compte créé avec succès ✅</h2>
    <a href='index.html'>Retour</a>
    ";

}else{

    echo "Erreur : " . mysqli_error($conn);

}

?>

