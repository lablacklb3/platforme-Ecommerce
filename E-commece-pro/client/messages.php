<?php
session_start();
if(!isset($_SESSION['user_id'])){ header("Location: ../auth/login.php"); exit; }
include("../config/db.php");

$client = $_SESSION['user_id'];
$admin = 1; // ID admin par défaut

// Envoi du message
if(isset($_POST['send'])){
    $msg = $_POST['message'];
    $conn->query("INSERT INTO messages (sender_id,receiver_id,message) VALUES ($client,$admin,'$msg')");
}

// Récupérer tous les messages entre le client et admin
$res = $conn->query("
SELECT * FROM messages 
WHERE (sender_id=$client AND receiver_id=$admin) 
   OR (sender_id=$admin AND receiver_id=$client) 
ORDER BY date_msg ASC
");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Messagerie</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<h2>Messagerie</h2>

<div id="chat">
<?php while($m = $res->fetch_assoc()){ ?>
<p class="message <?= ($m['sender_id']==$client) ? 'client':'admin' ?>">
    <?= htmlspecialchars($m['message']) ?>
</p>
<?php } ?>
</div>

<form id="chat-form" method="POST">
<input type="text" name="message" placeholder="Votre message..." required>
<button type="submit" name="send"><i class="fas fa-paper-plane"></i> Envoyer</button>
</form>

</body>
</html>
