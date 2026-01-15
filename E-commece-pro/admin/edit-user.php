<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    die("Accès refusé");
}

include("../config/db.php");

// Vérifier que l'ID utilisateur est passé
if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    die("Utilisateur invalide");
}

$user_id = (int)$_GET['id'];

// Récupérer l'utilisateur
$res = $conn->query("SELECT id, nom, email, role FROM users WHERE id=$user_id");
if($res->num_rows == 0){
    die("Utilisateur introuvable");
}

$user = $res->fetch_assoc();

// Traitement du formulaire
if(isset($_POST['save'])){
    $nom = $_POST['nom'] ?? '';
    $email = $_POST['email'] ?? '';
    $role = $_POST['role'] ?? 'client';

    // Mettre à jour
    $stmt = $conn->prepare("UPDATE users SET nom=?, email=?, role=? WHERE id=?");
    $stmt->bind_param("sssi", $nom, $email, $role, $user_id);
    $stmt->execute();

    header("Location: users.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Éditer utilisateur #<?= $user['id'] ?></title>
<link rel="stylesheet" href="../assets/css/style.css">
<style>
form { max-width: 400px; margin: 20px auto; background: #fff; padding: 20px; border-radius: 8px; }
input, select { width: 100%; padding: 8px; margin-bottom: 15px; border-radius: 5px; border: 1px solid #ccc; }
button { padding: 10px 15px; border: none; border-radius: 5px; background: #4facfe; color: #fff; cursor: pointer; }
button:hover { opacity: 0.9; }
</style>
</head>
<body>

<h2>Éditer utilisateur #<?= $user['id'] ?></h2>

<form method="POST">
    <label>Nom :</label>
    <input type="text" name="nom" value="<?= htmlspecialchars($user['nom']) ?>" required>

    <label>Email :</label>
    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>

    <label>Rôle :</label>
    <select name="role" required>
        <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
        <option value="client" <?= $user['role']=='client'?'selected':'' ?>>Client</option>
    </select>

    <button type="submit" name="save">💾 Enregistrer</button>
</form>

<div style="text-align:center; margin-top:20px;">
    <a href="users.php" class="cat-btn"><i class="fas fa-arrow-left"></i> Retour aux utilisateurs</a>
</div>

</body>
</html>
