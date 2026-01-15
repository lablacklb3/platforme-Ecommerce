<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

include("../config/db.php");

$user_id = $_SESSION['user_id'];

// Vérifier que l'ID de commande est passé
if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    die("Commande invalide");
}

$commande_id = (int)$_GET['id'];

// Récupérer la commande et son statut
$res_commande = $conn->query("
    SELECT id, user_id, total, COALESCE(status,'en_attente') AS status, created_at
    FROM commandes
    WHERE id = $commande_id AND user_id = $user_id
");
if($res_commande->num_rows == 0){
    die("Commande introuvable");
}
$commande = $res_commande->fetch_assoc();

// Récupérer les articles de la commande
$res_articles = $conn->query("
    SELECT ci.quantite, ci.prix, a.nom, a.image
    FROM commande_items ci
    JOIN articles a ON ci.article_id = a.id
    WHERE ci.commande_id = $commande_id
");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Détail de la commande #<?= htmlspecialchars($commande['id']) ?></title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>

<body>

<div class="nav">
    <a href="commande-historique.php"><i class="fas fa-arrow-left"></i> Retour Historique</a>
</div>

<h2>Détail de la commande #<?= htmlspecialchars($commande['id']) ?></h2>

<div class="commande-card status-<?= htmlspecialchars($commande['status']) ?>">
    <p><b>Date :</b> <?= htmlspecialchars($commande['created_at']) ?></p>
    <p><b>Statut :</b> <?= ucfirst(htmlspecialchars($commande['status'])) ?></p>

    <div class="articles-list">
        <?php if($res_articles->num_rows > 0){ ?>
            <?php while($a = $res_articles->fetch_assoc()){ ?>
                <div class="article-item">
                    <?php if(!empty($a['image'])){ ?>
                        <img src="../assets/images/<?= htmlspecialchars($a['image']) ?>" alt="<?= htmlspecialchars($a['nom']) ?>">
                    <?php } ?>
                    <div class="article-details">
                        <p><b><?= htmlspecialchars($a['nom']) ?></b></p>
                        <p>Quantité : <?= htmlspecialchars($a['quantite']) ?></p>
                        <p class="price">Prix unitaire : <?= htmlspecialchars($a['prix']) ?> DA</p>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <p>Aucun article dans cette commande.</p>
        <?php } ?>
    </div>

    <p class="total">Total : <?= htmlspecialchars($commande['total']) ?> DA</p>
</div>

</body>
</html>
