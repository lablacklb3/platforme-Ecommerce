<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Commande confirmée</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h2>✅ Commande confirmée</h2>
<p>Merci pour votre commande !</p>

<a href="index.php" class="btn primary">Retour à la boutique</a>

</body>
</html>
