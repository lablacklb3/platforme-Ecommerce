<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    die("Accès refusé");
}
include("../config/db.php");
include("log_helper.php");


/* =========================
   Modifier statut + sécurité stock
========================= */
if(isset($_POST['status'], $_POST['commande_id'])){
    $new_status  = $_POST['status'];
    $commande_id = (int)$_POST['commande_id'];

    // 🔹 ancien statut
    $old = $conn->query("SELECT status FROM commandes WHERE id=$commande_id")->fetch_assoc();
    $old_status = $old['status'] ?? '';

    // 🔒 BLOQUER toute modif si déjà livrée (sauf droit spécial)
    if(
        $old_status === 'livrée' &&
        empty($_SESSION['droit_modif_livree'])
    ){
        // ❌ admin simple → aucune action
    } else {

        // 1️⃣ mise à jour du statut
        $stmt = $conn->prepare("UPDATE commandes SET status=? WHERE id=?");
        $stmt->bind_param("si", $new_status, $commande_id);
        $stmt->execute();

        // 2️⃣ décrémenter stock UNIQUEMENT au passage → livrée
        if($old_status !== 'livrée' && $new_status === 'livrée'){
            $items = $conn->query("
                SELECT article_id, quantite
                FROM commande_items
                WHERE commande_id = $commande_id
            ");

            while($item = $items->fetch_assoc()){
                $article_id = (int)$item['article_id'];
                $qte = (int)$item['quantite'];

                $conn->query("
                    UPDATE articles
                    SET stock = stock - $qte
                    WHERE id = $article_id
                ");
            }
        }
    }
}

/* =========================
   Filtres admin
========================= */
$email  = $_GET['email']  ?? '';
$status = $_GET['status'] ?? '';
$date   = $_GET['date']   ?? '';

$where = "WHERE 1";

if($email){
    $email = $conn->real_escape_string($email);
    $where .= " AND u.email LIKE '%$email%'";
}
if($status){
    $status = $conn->real_escape_string($status);
    $where .= " AND c.status='$status'";
}
if($date){
    $date = $conn->real_escape_string($date);
    $where .= " AND DATE(c.created_at)='$date'";
}

/* =========================
   Commandes
========================= */
$res = $conn->query("
SELECT c.*, u.email
FROM commandes c
JOIN users u ON c.user_id = u.id
$where
ORDER BY c.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Commandes</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h2>📦 Commandes</h2>

<?php while($c = $res->fetch_assoc()){ ?>
<div class="article <?= strtolower(str_replace(' ', '-', $c['status'])) ?>">
    <h4>Commande #<?= $c['id'] ?></h4>
    <p>Client : <?= htmlspecialchars($c['email']) ?></p>
    <p>Total : <span class="price"><?= $c['total'] ?> DA</span></p>

    <form method="POST">
        <input type="hidden" name="commande_id" value="<?= $c['id'] ?>">
        <select name="status" onchange="this.form.submit()">
            <option value="en attente" <?= $c['status']=='en attente'?'selected':'' ?>>En attente</option>
            <option value="validée" <?= $c['status']=='validée'?'selected':'' ?>>Validée</option>
            <option value="livrée" <?= $c['status']=='livrée'?'selected':'' ?>>Livrée</option>
        </select>
    </form>

    <a href="commande-detail.php?id=<?= $c['id'] ?>" class="cat-btn">
        Voir détail
    </a>
</div>
<?php } ?>

</body>
</html>
