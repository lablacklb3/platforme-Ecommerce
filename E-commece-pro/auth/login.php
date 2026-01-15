<?php
session_start();
include("../config/db.php");

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $res = $conn->query("SELECT * FROM users WHERE email='$email'");
    $user = $res->fetch_assoc();

    if($user && password_verify($password,$user['password'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        
        $_SESSION['droit_modif_livree'] = $user['droit_modif_livree'];

        if($user['role']=='admin'){
            header("Location: ../admin/articles.php");
        } else {
            header("Location: ../client/index.php");
        }
        exit;
    } else {
        $error = "Email ou mot de passe incorrect";
    }
    
}

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Connexion</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<h2>Connexion</h2>
<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="POST">
    <input name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Mot de passe" required>
    <button name="login">Connexion</button>
</form>
</body>
</html>
