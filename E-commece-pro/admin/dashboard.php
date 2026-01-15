<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    die("Accès refusé");
}
include("../config/db.php");

// Statistiques
$totalCommandes = $conn->query("SELECT COUNT(*) as t FROM commandes")->fetch_assoc()['t'];
$totalClients = $conn->query("SELECT COUNT(*) as t FROM users WHERE role='client'")->fetch_assoc()['t'];
$totalVentes = $conn->query("SELECT COALESCE(SUM(total),0) as t FROM commandes")->fetch_assoc()['t'];

// Statuts
$attente = $conn->query("SELECT COUNT(*) t FROM commandes WHERE status='en attente'")->fetch_assoc()['t'];
$valide  = $conn->query("SELECT COUNT(*) t FROM commandes WHERE status='validée'")->fetch_assoc()['t'];
$livre   = $conn->query("SELECT COUNT(*) t FROM commandes WHERE status='livrée'")->fetch_assoc()['t'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- NAV -->
<div class="nav">
    <a href="articles.php"><i class="fas fa-box"></i> Articles</a>
    <a href="categories.php"><i class="fas fa-tags"></i> Catégories</a>
    <a href="commandes.php"><i class="fas fa-truck"></i> Commandes</a>
    <a href="messages.php"><i class="fas fa-envelope"></i> Messages</a>
    <a href="../auth/logout.php"><i class="fas fa-right-from-bracket"></i> Déconnexion</a>
</div>

<h2>📊 Dashboard Admin</h2>

<div class="features">
    <div class="feature">
        <i class="fas fa-shopping-cart"></i>
        <h3>Commandes</h3>
        <p><?= $totalCommandes ?></p>
    </div>

    <div class="feature">
        <i class="fas fa-users"></i>
        <h3>Clients</h3>
        <p><?= $totalClients ?></p>
    </div>

    <div class="feature">
        <i class="fas fa-money-bill-wave"></i>
        <h3>Ventes</h3>
        <p><?= number_format($totalVentes,2) ?> DA</p>
    </div>

    <div class="feature orange">
        <i class="fas fa-clock"></i>
        <h3>En attente</h3>
        <p><?= $attente ?></p>
    </div>

    <div class="feature green">
        <i class="fas fa-check"></i>
        <h3>Validées</h3>
        <p><?= $valide ?></p>
    </div>

    <div class="feature blue">
        <i class="fas fa-truck"></i>
        <h3>Livrées</h3>
        <p><?= $livre ?></p>
    </div>
</div>

</body>
</html>
