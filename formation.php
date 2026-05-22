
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
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>EduSpace - Formations</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial;
    background:#f3f4f6;
    color:#111827;
}

/* NAVBAR */

nav{
    background:#111827;
    padding:18px 8%;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{
    display:flex;
    align-items:center;
    gap:10px;
    color:white;
    font-size:22px;
    font-weight:bold;
}

.logo-box{
    width:40px;
    height:40px;
    background:#2563eb;
    border-radius:10px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:20px;
}

.menu a{
    color:white;
    text-decoration:none;
    margin-left:20px;
    transition:0.3s;
}

.menu a:hover{
    color:#60a5fa;
}

/* HERO */

.hero{
    padding:70px 8%;
    text-align:center;
    background:linear-gradient(to right,#111827,#1e3a8a);
    color:white;
}

.hero h1{
    font-size:50px;
    margin-bottom:15px;
}

.hero p{
    max-width:700px;
    margin:auto;
    line-height:1.7;
    opacity:0.9;
}

.stats{
    display:flex;
    justify-content:center;
    gap:30px;
    margin-top:40px;
    flex-wrap:wrap;
}

.stat{
    background:rgba(255,255,255,0.1);
    padding:20px 30px;
    border-radius:15px;
    backdrop-filter:blur(5px);
}

.stat h2{
    font-size:28px;
}

/* CONTAINER */

.container{
    width:90%;
    margin:auto;
    padding:50px 0;
}

/* TOOLBAR */

.toolbar{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
    margin-bottom:30px;
}

input,button{
    padding:12px;
    border:none;
    border-radius:10px;
}

input{
    flex:1;
    min-width:200px;
}

button{
    background:#111827;
    color:white;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#2563eb;
}

/* GRID */

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
    gap:25px;
}

/* CARD */

.card{
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.card-top{
    height:8px;
    background:#2563eb;
}

.card-content{
    padding:25px;
}

.badge{
    background:#dbeafe;
    color:#1d4ed8;
    padding:6px 12px;
    border-radius:20px;
    font-size:13px;
    font-weight:bold;
}

.card h2{
    margin:15px 0;
    font-size:24px;
}

.card p{
    color:#6b7280;
    line-height:1.6;
}

.meta{
    margin-top:15px;
    font-size:14px;
    color:#374151;
}

.price{
    font-size:28px;
    font-weight:bold;
    margin:20px 0;
}

.btn{
    display:inline-block;
    background:#111827;
    color:white;
    padding:12px 18px;
    border-radius:10px;
    text-decoration:none;
    transition:0.3s;
}

.btn:hover{
    background:#2563eb;
}

/* FOOTER */

footer{
    background:#111827;
    color:white;
    text-align:center;
    padding:25px;
    margin-top:50px;
}

@media(max-width:700px){

.hero h1{
    font-size:35px;
}

nav{
    flex-direction:column;
    gap:15px;
}

}

</style>
</head>

<body>

<nav>

<div class="logo">
    <div class="logo-box">🎓</div>
    EduSpace
</div>

<div class="menu">
    <a href="pageacceuil.html">Accueil</a>
    <a href="formation.php">Formations</a>
    <a href="profil_form.html">Profil</a>
</div>

</nav>

<!-- HERO -->

<section class="hero">

<h1>Découvrez Nos Formations</h1>

<p>
Développez vos compétences grâce à nos formations modernes
dans plusieurs domaines : développement, design,
marketing et technologie.
</p>

<div class="stats">

    <div class="stat">
        <h2>100+</h2>
        <span>Étudiants</span>
    </div>

    <div class="stat">
        <h2>25+</h2>
        <span>Formations</span>
    </div>

    <div class="stat">
        <h2>3</h2>
        <span>Niveaux</span>
    </div>

</div>

</section>

<div class="container">

<form method="GET" class="toolbar">

<input type="text"
       name="search"
       placeholder="Rechercher une formation..."
       value="<?= htmlspecialchars($search) ?>">

<button type="submit">
Rechercher
</button>

<a href="formation.php">
<button type="button">Tous</button>
</a>

<?php foreach($niveaux as $niv): ?>

<a href="?niveau=<?= urlencode($niv) ?>">
<button type="button">
<?= $niv ?>
</button>
</a>

<?php endforeach; ?>

</form>

<div class="grid">

<?php

if(mysqli_num_rows($result) > 0){

while($f = mysqli_fetch_assoc($result)){

?>

<div class="card">

<div class="card-top"></div>

<div class="card-content">

<span class="badge">
<?= htmlspecialchars($f['niveau']) ?>
</span>

<h2>
<?= htmlspecialchars($f['titre']) ?>
</h2>

<p>
<?= htmlspecialchars($f['description']) ?>
</p>

<div class="meta">
⏱ Durée : <?= htmlspecialchars($f['duree']) ?>
</div>

<div class="price">

<?php

if($f['prix'] == 0){
    echo "Gratuit";
}else{
    echo $f['prix'] . " €";
}

?>

</div>

<a class="btn" href="profil_form.html">
S'inscrire →
</a>

</div>
</div>

<?php

}

}else{

echo "<h3>Aucune formation trouvée</h3>";

}

?>

</div>
</div>

<footer>

<p>© 2026 EduSpace - Plateforme de formations en ligne</p>

</footer>

</body>
</html>
