<?php
session_start();
if(!isset($_SESSION['user_id']) || empty($_SESSION['panier'])){
    header("Location: panier.php");
    exit;
}

include("../config/db.php");

$user_id = $_SESSION['user_id'];
$total = 0;

/* Calcul total */
$ids = array_keys($_SESSION['panier']);
$idList = implode(',', $ids);
$res = $conn->query("SELECT * FROM articles WHERE id IN ($idList)");

$articles = [];
while($a = $res->fetch_assoc()){
    $qte = $_SESSION['panier'][$a['id']];
    $total += $a['prix'] * $qte;
    $articles[] = $a;
}

/* Créer commande */
$stmt = $conn->prepare("INSERT INTO commandes (user_id, total) VALUES (?, ?)");
$stmt->bind_param("id", $user_id, $total);
$stmt->execute();

$commande_id = $stmt->insert_id;

/* Ajouter articles */
$stmtItem = $conn->prepare("
    INSERT INTO commande_items (commande_id, article_id, quantite, prix)
    VALUES (?, ?, ?, ?)
");

foreach($articles as $a){
    $qte = $_SESSION['panier'][$a['id']];
    $stmtItem->bind_param("iiid", $commande_id, $a['id'], $qte, $a['prix']);
    $stmtItem->execute();
}

/* Vider panier */
unset($_SESSION['panier']);

header("Location: confirmation.php?id=$commande_id");
exit;
