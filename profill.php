<?php
$nom = "Haddadi ";
$prenom = "Azer";
$email = "azerhadaddi08@email.com";
$ville = "Tunis";
$formation = "Développement Web";
$email = "azerhadaddi08@email.com";
echo "<p>Bienvenue $prenom dans la formation $formation</p>";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Profil utilisateur</title>
</head>
<body>
<h1>Profil utilisateur</h1>
<p><strong>Nom :</strong> <?= $nom ?></p>
<p><strong>Prénom :</strong> <?= $prenom ?></p>
<p><strong>Email :</strong> <?= $email ?></p>
<p><strong>Ville :</strong> <?= $ville ?></p>
<p><strong>Formation :</strong> <?= $formation ?></p>
</body>
</html>
