<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

include("../config/db.php");

$user_id = $_SESSION['user_id'];

// Récupérer toutes les commandes de l'utilisateur
// COALESCE pour que status jamais NULL
$res = $conn->query("
    SELECT id, user_id, total, COALESCE(status, 'en_attente') AS status, created_at
    FROM commandes
    WHERE user_id = $user_id
    ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Historique des commandes</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


</head>

<body>

<div class="nav">
    <a href="profile.php"><i class="fas fa-arrow-left"></i> Retour profil</a>
</div>

<h2>📦 Historique de mes commandes</h2>

<?php if($res->num_rows > 0){ ?>
    <?php while($c = $res->fetch_assoc()){ 

        // fallback sécurisé si status vide ou inconnu
        $status = !empty($c['status']) ? $c['status'] : 'en_attente';
        $status_class = in_array($status, ['en_attente','valide','livre']) ? $status : '';
    ?>

        <div class="commande-card status-<?= htmlspecialchars($status_class) ?>">
            <p><b>Commande #<?= htmlspecialchars($c['id']) ?></b></p>
            <p>Date : <?= htmlspecialchars($c['created_at']) ?></p>
            <p>Total : <span class="price"><?= htmlspecialchars($c['total']) ?> DA</span></p>
            <p>Statut : <b><?= ucfirst(htmlspecialchars($status)) ?></b></p>
            <a href="commande-detail.php?id=<?= $c['id'] ?>" class="cat-btn" style="margin-top:10px; display:inline-block;">
    <i class="fas fa-eye"></i> Voir détails
</a>

        </div>

    <?php } ?>
<?php } else { ?>
    <p style="text-align:center;margin-top:30px;">Aucune commande trouvée.</p>
<?php } ?>

</body>
</html>
