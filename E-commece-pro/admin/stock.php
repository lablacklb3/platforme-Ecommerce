<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    die("Accès refusé");
}

include("../config/db.php");

/* =========================
   Modifier la quantité (AJAX)
========================= */
if(isset($_POST['article_id'], $_POST['quantite'])){
    $article_id = (int)$_POST['article_id'];
    $quantite = (int)$_POST['quantite'];
    $stmt = $conn->prepare("UPDATE articles SET stock=? WHERE id=?");
    $stmt->bind_param("ii", $quantite, $article_id);
    $stmt->execute();

    // Retour JSON si AJAX
    if(isset($_POST['ajax'])){
        echo json_encode(['success'=>true, 'quantite'=>$quantite]);
        exit;
    }
}

/* =========================
   Récupérer tous les articles
========================= */
$res = $conn->query("SELECT id, nom, stock FROM articles ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion du Stock</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body { font-family: Arial,sans-serif; background: #f5f5f5; padding: 20px; color: #333; }
h2 { margin-bottom: 20px; }
.stock-table { width: 100%; border-collapse: collapse; margin-top: 15px; background: #fff; }
.stock-table th, .stock-table td { border: 1px solid #ddd; padding: 10px; text-align: center; }
.stock-table th { background: #4facfe; color: #fff; }
.low-stock { background: #f95f53; color: #fff; }
.ok-stock { background: #43e97b; color: #fff; }
input[type=number] { width: 60px; padding: 5px; text-align: center; }
.btn { padding: 5px 10px; border: none; border-radius: 5px; cursor: pointer; color: #fff; margin: 0 2px; }
.btn.plus { background: #4caf50; }
.btn.minus { background: #f44336; }
.btn.update { background: #2196F3; }
.btn:hover { opacity: 0.8; }
.nav { margin-bottom: 20px; }
.nav a { text-decoration: none; color: #4facfe; margin-right: 15px; }
#toast { position: fixed; bottom: 20px; right: 20px; background: #43e97b; color: #fff; padding: 10px 20px; border-radius: 5px; display:none; }
.search-bar { margin-bottom: 15px; }
.search-bar input { padding: 5px 10px; width: 250px; border-radius: 5px; border: 1px solid #ccc; }
</style>
</head>
<body>

<div class="nav">
    <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
    <a href="articles.php"><i class="fas fa-box"></i> Articles</a>
    <a href="../auth/logout.php"><i class="fas fa-right-from-bracket"></i> Déconnexion</a>
</div>

<h2>📦 Gestion du Stock</h2>

<!-- Recherche -->
<input type="text" id="search" class="search-bar" placeholder="Rechercher un article...">

<table class="stock-table" id="stock-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Article</th>
            <th>Stock</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while($a = $res->fetch_assoc()){ 
            $class = ($a['stock'] <= 5) ? 'low-stock' : 'ok-stock';
        ?>
        <tr class="<?= $class ?>">
            <td><?= $a['id'] ?></td>
            <td><?= htmlspecialchars($a['nom']) ?></td>
            <td>
                <input type="number" value="<?= $a['stock'] ?>" min="0" class="quantite" data-id="<?= $a['id'] ?>">
            </td>
            <td>
                <button class="btn plus" data-id="<?= $a['id'] ?>">+</button>
                <button class="btn minus" data-id="<?= $a['id'] ?>">-</button>
                <button class="btn update" data-id="<?= $a['id'] ?>">💾</button>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

<div id="toast"></div>

<script>
// Afficher toast
function showToast(msg){
    const toast = document.getElementById('toast');
    toast.innerText = msg;
    toast.style.display = 'block';
    setTimeout(()=>{toast.style.display='none';},2000);
}

// Recherche en temps réel
document.getElementById('search').addEventListener('keyup', function(){
    const val = this.value.toLowerCase();
    document.querySelectorAll('#stock-table tbody tr').forEach(row=>{
        row.style.display = row.children[1].innerText.toLowerCase().includes(val) ? '' : 'none';
    });
});

// Gestion boutons + / - / update
document.querySelectorAll('.btn').forEach(btn=>{
    btn.addEventListener('click', function(){
        const id = this.dataset.id;
        const input = document.querySelector('.quantite[data-id="'+id+'"]');
        let val = parseInt(input.value);

        if(this.classList.contains('plus')) val++;
        if(this.classList.contains('minus')) val = Math.max(0, val-1);

        if(this.classList.contains('plus') || this.classList.contains('minus')){
            input.value = val;
        }

        if(this.classList.contains('update')){
            // AJAX
            const xhr = new XMLHttpRequest();
            xhr.open('POST','stock.php',true);
            xhr.setRequestHeader('Content-type','application/x-www-form-urlencoded');
            xhr.onload = function(){
                if(xhr.status === 200){
                    showToast("Stock mis à jour ✅");
                    const row = input.closest('tr');
                    if(val <=5) row.className='low-stock';
                    else row.className='ok-stock';
                }
            }
            xhr.send('article_id='+id+'&quantite='+val+'&ajax=1');
        }
    });
});
</script>

</body>
</html>
