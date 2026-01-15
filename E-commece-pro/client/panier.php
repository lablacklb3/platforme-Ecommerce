<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

include("../config/db.php");

if(!isset($_SESSION['panier'])){
    $_SESSION['panier'] = [];
}

/* ACTIONS */
if(isset($_GET['action'], $_GET['id'])){
    $id = (int) $_GET['id'];

    if($_GET['action'] === 'add'){
        $_SESSION['panier'][$id] = ($_SESSION['panier'][$id] ?? 0) + 1;
    }

    if($_GET['action'] === 'remove'){
        unset($_SESSION['panier'][$id]);
    }

    if($_GET['action'] === 'plus'){
        $_SESSION['panier'][$id]++;
    }

    if($_GET['action'] === 'minus'){
        if($_SESSION['panier'][$id] > 1){
            $_SESSION['panier'][$id]--;
        }
    }
}

/* RÉCUPÉRATION ARTICLES */
$ids = array_keys($_SESSION['panier']);
$articles = [];

if($ids){
    $idList = implode(',', $ids);
    $res = $conn->query("SELECT * FROM articles WHERE id IN ($idList)");
    while($row = $res->fetch_assoc()){
        $articles[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Mon panier</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="nav">
    <a href="index.php">← Continuer achats</a>
</div>

<h2>🛒 Mon panier</h2>

<?php if(!$articles){ ?>
    <p>Votre panier est vide.</p>
<?php } else { ?>

<?php $total = 0; ?>

<?php foreach($articles as $a): 
    $qte = $_SESSION['panier'][$a['id']];
    $sousTotal = $a['prix'] * $qte;
    $total += $sousTotal;
?>
<div class="panier-item">
    <div>
        <h4><?= $a['nom'] ?></h4>
        <p class="price"><?= number_format($a['prix'],2) ?> DA</p>
        <p>Quantité : <?= $qte ?></p>
    </div>

    <div>
        <a href="?action=minus&id=<?= $a['id'] ?>">➖</a>
        <a href="?action=plus&id=<?= $a['id'] ?>">➕</a>
        <a href="?action=remove&id=<?= $a['id'] ?>" style="color:red;">❌</a>
    </div>
</div>
<?php endforeach; ?>

<h3>Total : <span class="price"><?= number_format($total,2) ?> DA</span></h3>

<form method="POST" action="commande.php">
    <button class="btn primary">
        <i class="fas fa-check"></i> Valider la commande
    </button>
</form>

<?php } ?>

</body>
</html>
