<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    die("Accès refusé");
}
include("../config/db.php");

/* Ajouter catégorie */
if(isset($_POST['add'])){
    $nom = $_POST['nom'] ?? '';
    $stmt = $conn->prepare("INSERT INTO categories (nom) VALUES (?)");
    $stmt->bind_param("s", $nom);
    $stmt->execute();
}

/* Supprimer catégorie */
if(isset($_GET['delete'])){
    $id = (int) $_GET['delete'];
    $conn->query("DELETE FROM categories WHERE id=$id");
}

$res = $conn->query("SELECT * FROM categories");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Catégories</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    
    <div class="nav">
    <a href="articles.php" class="cat-btn">
        <i class="fas fa-arrow-left"></i> Retour Admin
    </a>
</div>

<h2>📂 Catégories</h2>

<form method="POST">
    <input type="text" name="nom" placeholder="Nouvelle catégorie" required>
    <button name="add">Ajouter</button>
</form>

<h3>Catégories existantes</h3>
<?php while($c = $res->fetch_assoc()){ ?>
<div class="article">
    <p><?= $c['nom'] ?> 
        <a href="?delete=<?= $c['id'] ?>" style="color:red;">Supprimer</a>
    </p>
</div>
<?php } ?>

</body>
</html>
