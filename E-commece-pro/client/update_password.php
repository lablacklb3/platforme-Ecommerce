<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

include("../config/db.php");

$user_id = $_SESSION['user_id'];

$old = $_POST['old_password'] ?? '';
$new = $_POST['new_password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

if($new !== $confirm){
    die("❌ Les mots de passe ne correspondent pas");
}

// Récupérer l'ancien mot de passe
$stmt = $conn->prepare("SELECT password FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();

if(!password_verify($old, $user['password'])){
    die("❌ Ancien mot de passe incorrect");
}

// Mettre à jour
$newHash = password_hash($new, PASSWORD_DEFAULT);

$stmt2 = $conn->prepare("UPDATE users SET password=? WHERE id=?");
$stmt2->bind_param("si", $newHash, $user_id);
$stmt2->execute();

header("Location: profile.php");
exit;
