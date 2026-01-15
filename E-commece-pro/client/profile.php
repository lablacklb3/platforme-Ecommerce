<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon profil</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="nav">
    <a href="index.php"><i class="fas fa-arrow-left"></i> Retour</a>
</div>

<h2>👤 Mon profil</h2>

<div class="profile-box">

    <p><b>Email :</b> <?= htmlspecialchars($_SESSION['email'] ?? 'Non défini') ?></p>
    <p><b>Rôle :</b> <?= htmlspecialchars($_SESSION['role']) ?></p>

    <hr>

    <h3>🔐 Changer le mot de passe</h3>

    

    <form method="POST" action="update_password.php">
        <input type="password" name="old_password" placeholder="Ancien mot de passe" required>
        <input type="password" name="new_password" placeholder="Nouveau mot de passe" required>
        <input type="password" name="confirm_password" placeholder="Confirmer le mot de passe" required>

        <button type="submit">
            <i class="fas fa-key"></i> Mettre à jour
        </button>
    </form>

    <hr>


    <a href="commande-historique.php" class="cat-btn" style="margin-bottom:15px;display:inline-block;">
    <i class="fas fa-box"></i> Mes commandes
</a>


    <h3>⚙️ Paramètres (bientôt)</h3>
    <p>🌍 Langue</p>
    <p>🌙 Thème sombre</p>

</div>

</body>
</html>
