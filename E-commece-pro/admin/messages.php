<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role']!='admin'){ die("Accès refusé"); }
include("../config/db.php");

$admin = $_SESSION['user_id'];

if(isset($_POST['send'])){
    $msg = $_POST['message'];
    $client = $_POST['client_id'];
    $conn->query("INSERT INTO messages (sender_id,receiver_id,message) VALUES ($admin,$client,'$msg')");
}

// Liste des clients ayant échangé un message avec l'admin
$clients = $conn->query("SELECT DISTINCT u.id, u.nom FROM users u JOIN messages m ON (u.id = m.sender_id OR u.id = m.receiver_id) WHERE u.role='client'");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Messagerie Admin</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<h2>MESSAGERIE ADMIN</h2>

<?php while($client_user=$clients->fetch_assoc()){ 
    $client_id = $client_user['id'];
    $chat_res = $conn->query("
        SELECT * FROM messages 
        WHERE (sender_id=$admin AND receiver_id=$client_id) 
           OR (sender_id=$client_id AND receiver_id=$admin) 
        ORDER BY date_msg ASC
    ");
?>
<h3>Chat avec <?= $client_user['nom'] ?></h3>
<div id="chat">
<?php while($m=$chat_res->fetch_assoc()){ ?>
<p class="message <?= ($m['sender_id']==$admin)?'client':'admin' ?>">
    <?= htmlspecialchars($m['message']) ?>
</p>
<?php } ?>
</div>

<form id="chat-form" method="POST">
<input type="hidden" name="client_id" value="<?= $client_id ?>">
<input type="text" name="message" placeholder="Répondre..." required>
<button type="submit" name="send"><i class="fas fa-paper-plane"></i> Envoyer</button>
</form>
<hr>
<?php } ?>

</body>
</html>
