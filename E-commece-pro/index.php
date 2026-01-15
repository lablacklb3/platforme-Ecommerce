<?php
session_start();

// Redirection intelligente
if(isset($_SESSION['user_id'])){
    if($_SESSION['role'] === 'admin'){
        header("Location: admin/articles.php");
        exit;
    } else {
        header("Location: client/index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>E-commerce Pro</title>

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/HOME.css">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="home">

<!-- HERO -->
<section class="hero">
    <div class="hero-content">
        <h1>E-commerce Pro</h1>
        <p>La meilleure plateforme pour acheter vos produits en toute simplicité</p>

        <div class="hero-buttons">
            <a href="auth/login.php" class="btn primary">
                <i class="fas fa-sign-in-alt"></i> Connexion
            </a>
            <a href="auth/register.php" class="btn outline">
                <i class="fas fa-user-plus"></i> Inscription
            </a>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section class="features">
    <div class="feature">
        <i class="fas fa-truck-fast"></i>
        <h3>Livraison rapide</h3>
        <p>Recevez vos produits en un temps record.</p>
    </div>

    <div class="feature">
        <i class="fas fa-lock"></i>
        <h3>Paiement sécurisé</h3>
        <p>Vos données sont protégées.</p>
    </div>

    <div class="feature">
        <i class="fas fa-headset"></i>
        <h3>Support 24/7</h3>
        <p>Une équipe à votre écoute.</p>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    © <?= date('Y') ?> E-commerce Pro — Tous droits réservés
     
    <!-- SOCIAL LINKS -->
<div class="social-links">
    <a href="https://facebook.com/habib lablack" target="_blank" class="fb">
        <i class="fab fa-facebook-f"></i>
    </a>

    <a href="https://instagram.com/habib_lbk" target="_blank" class="ig">
        <i class="fab fa-instagram"></i>
    </a>

    <a href="https://tiktok.com/habib_lbk" target="_blank" class="tt">
        <i class="fab fa-tiktok"></i>
    </a>

    <a href="https://wa.me/2130555631945" target="_blank" class="wa">
        <i class="fab fa-whatsapp"></i>
    </a>
</div>

</footer>

</body>
</html>
