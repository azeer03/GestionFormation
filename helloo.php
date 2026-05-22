```php
<?php

$conn = mysqli_connect("localhost", "root", "", "gestionn_formations");

if (!$conn) {
    die("Erreur connexion");
}

$search = $_GET['search'] ?? '';
$niveau = $_GET['niveau'] ?? '';

$sql = "SELECT * FROM formations WHERE 1";

if (!empty($search)) {
    $sql .= " AND titre LIKE '%$search%'";
}

if (!empty($niveau)) {
    $sql .= " AND niveau='$niveau'";
}

$sql .= " ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

$niveaux = ["Débutant", "Intermédiaire", "Avancé"];

?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Formations</title>

<style>

body{
    font-family:Arial;
    background:#f5f5f5;
    margin:0;
}

nav{
    background:#111827;
    padding:15px;
}

nav a{
    color:white;
    text-decoration:none;
    margin-right:20px;
}

.container{
    width:90%;
    margin:auto;
    padding:30px 0;
}

.toolbar{
    margin-bottom:20px;
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

input,button{
    padding:10px;
    border-radius:8px;
    border:1px solid #ccc;
}

button{
    background:#111827;
    color:white;
    cursor:pointer;
}

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
    gap:20px;
}

.card{
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

.badge{
    background:#eee;
    padding:5px 10px;
    border-radius:20px;
    font-size:12px;
}

.price{
    font-size:22px;
    font-weight:bold;
    margin:15px 0;
}

.btn{
    background:#111827;
    color:white;
    padding:10px 15px;
    border-radius:8px;
    text-decoration:none;
}

</style>

</head>
<body>

<nav>
    <a href="#">Accueil</a>
    <a href="#">Formations</a>
</nav>

<div class="container">

<h1>Nos Formations</h1>

<form method="GET" class="toolbar">

    <input type="text"
           name="search"
           placeholder="Recherche..."
           value="<?= $search ?>">

    <button type="submit">
        Rechercher
    </button>

</form>

<div class="toolbar">

    <a href="formations.php">
        <button>Tous</button>
    </a>

    <?php foreach($niveaux as $n): ?>

        <a href="?niveau=<?= $n ?>">
            <button><?= $n ?></button>
        </a>

    <?php endforeach; ?>

</div>

<div class="grid">

<?php

if(mysqli_num_rows($result) > 0){

    while($f = mysqli_fetch_assoc($result)){

?>

<div class="card">

    <span class="badge">
        <?= $f['niveau'] ?>
    </span>

    <h2>
        <?= $f['titre'] ?>
    </h2>

    <p>
        <?= $f['description'] ?>
    </p>

    <p>
        ⏱ <?= $f['duree'] ?>
    </p>

    <div class="price">

        <?php

        if($f['prix'] == 0){
            echo "Gratuit";
        }else{
            echo $f['prix'] . " €";
        }

        ?>

    </div>

    <a class="btn"
       href="profil_form.php?formation_id=<?= $f['id'] ?>">
       S'inscrire
    </a>

</div>

<?php

    }

}else{

    echo "<p>Aucune formation trouvée</p>";

}

?>

</div>
</div>

</body>
</html>
```
