<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    die("Accès refusé");
}

include("../config/db.php");

// Vérifier ID
if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    die("Commande invalide");
}

$commande_id = (int)$_GET['id'];

// Supprimer les articles liés
$conn->query("DELETE FROM commande_items WHERE commande_id = $commande_id");

// Supprimer la commande
$conn->query("DELETE FROM commandes WHERE id = $commande_id");

// Rediriger vers la liste des commandes avec toast (optionnel)
header("Location: commandes.php?deleted=1");
exit;
?>
