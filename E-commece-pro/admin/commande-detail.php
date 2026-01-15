<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    die("Accès refusé");
}

include("../config/db.php");

// Vérifier que l'ID de la commande est passé
if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    die("Commande invalide");
}

$commande_id = (int)$_GET['id'];

// Récupérer la commande et les infos du client
$res_commande = $conn->query("
    SELECT c.*, u.email, u.nom AS client_nom
    FROM commandes c
    JOIN users u ON c.user_id = u.id
    WHERE c.id = $commande_id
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
<title>Détail commande #<?= htmlspecialchars($commande['id']) ?></title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div class="nav">
    <a href="commandes.php"><i class="fas fa-arrow-left"></i> Retour Commandes</a>
</div>

<h2>Détail de la commande #<?= htmlspecialchars($commande['id']) ?></h2>

<div class="commande-card status-<?= strtolower(str_replace(' ', '-', $commande['status'])) ?>">
    <p><b>Client :</b> <?= htmlspecialchars($commande['client_nom']) ?> (<?= htmlspecialchars($commande['email']) ?>)</p>
    <p><b>Date :</b> <?= htmlspecialchars($commande['created_at']) ?></p>
    <p><b>Statut :</b> <?= ucfirst(htmlspecialchars($commande['status'])) ?></p>

    <form method="POST" action="commandes.php">
        <input type="hidden" name="commande_id" value="<?= $commande['id'] ?>">
        <select name="status" onchange="confirmStatusChange(this.form)">

            <option value="en attente" <?= $commande['status']=='en attente'?'selected':'' ?>>En attente</option>
            <option value="validée" <?= $commande['status']=='validée'?'selected':'' ?>>Validée</option>
            <option value="livrée" <?= $commande['status']=='livrée'?'selected':'' ?>>Livrée</option>
        </select>
    </form>

    <h3>Articles</h3>
    <div class="articles-list">
        <?php if($res_articles->num_rows > 0){ ?>
            <?php while($a = $res_articles->fetch_assoc()){ ?>
                <div class="article-item">
                    <?php if(!empty($a['image'])){ ?>
                        <img src="../assets/images/<?= htmlspecialchars($a['image']) ?>" alt="<?= htmlspecialchars($a['nom']) ?>" class="article-img">
                    <?php } ?>
                    <div class="article-details">
                        <p><b><?= htmlspecialchars($a['nom']) ?></b></p>
                        <p>Quantité : <?= htmlspecialchars($a['quantite']) ?></p>
                        <p class="price">Prix unitaire : <?= htmlspecialchars($a['prix']) ?> DA</p>
                        <p class="price">Sous-total : <?= htmlspecialchars($a['prix'] * $a['quantite']) ?> DA</p>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <p>Aucun article dans cette commande.</p>
        <?php } ?>
    </div>

    <p class="total"><b>Total commande :</b> <?= htmlspecialchars($commande['total']) ?> DA</p>
</div>
<!-- SUPPRESSION -->
<button type="button" class="cat-btn" id="delete-btn">
    <i class="fas fa-trash"></i> Supprimer la commande
</button>


<script>
document.getElementById('delete-btn').addEventListener('click', function(){
    Swal.fire({
        title: 'Êtes-vous sûr ?',
        text: "Cette action est irréversible !",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Oui, supprimer',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            // Redirection vers le script PHP qui supprime
            window.location.href = 'commande-supprimer.php?id=<?= $commande_id ?>';
        }
    });
});
</script>


</body>
</html>
