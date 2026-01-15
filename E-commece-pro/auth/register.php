<?php
include("../config/db.php");
if(isset($_POST['register'])){
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $conn->query("INSERT INTO users (nom,email,password) VALUES ('$nom','$email','$password')");
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Inscription</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<h2>Inscription</h2>
<form method="POST">
    <input name="nom" placeholder="Nom" required>
    <input name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Mot de passe" required>
    <button name="register">S'inscrire</button>
</form>
</body>
</html>
