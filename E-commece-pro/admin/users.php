<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    die("Accès refusé");
}
include("../config/db.php");

/* =========================
   Supprimer un utilisateur
========================= */
if(isset($_GET['delete']) && is_numeric($_GET['delete'])){
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: users.php");
    exit;
}

/* =========================
   Filtrage par rôle
========================= */
$role_filter = $_GET['role'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion des utilisateurs</title>
<style>
body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; color: #333; }
h2 { margin-bottom: 15px; }
table { width: 100%; border-collapse: collapse; background: #fff; margin-top: 15px; }
th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
th { background: #4facfe; color: #fff; }
tr:nth-child(even) { background: #f9f9f9; }
tr:hover { background: #e0f7ff; }
.btn { padding: 5px 10px; border: none; border-radius: 5px; color: #fff; cursor: pointer; font-size: 13px; text-decoration: none; margin-right: 5px; }
.btn.edit { background: #43e97b; }
.btn.delete { background: #f95f53; }
.btn.export { background: #4caf50; }
.btn.print { background: #2196F3; }
.btn:hover { opacity: 0.8; }
.nav { margin-bottom: 20px; }
.nav a { text-decoration: none; color: #4facfe; margin-right: 15px; }
.filters { margin-top: 10px; }
.filters a { padding: 5px 12px; margin-right: 5px; border-radius: 5px; border: 1px solid #ddd; background: #fff; cursor: pointer; text-decoration: none; color: #333; }
.filters a.active { background: #4facfe; color: #fff; border-color: #4facfe; }
.search-bar { margin-top: 10px; }
.search-bar input { padding: 5px 10px; width: 250px; border: 1px solid #ccc; border-radius: 5px; }
</style>
</head>
<body>

<div class="nav">
    <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
    <a href="articles.php"><i class="fas fa-box"></i> Articles</a>
    <a href="../auth/logout.php"><i class="fas fa-right-from-bracket"></i> Déconnexion</a>
</div>

<h2>📋 Gestion des utilisateurs</h2>

<!-- Filtrage -->
<div class="filters">
    <a href="users.php" class="<?= empty($role_filter)?'active':'' ?>">Tous</a>
    <a href="users.php?role=admin" class="<?= ($role_filter=='admin')?'active':'' ?>">Admins</a>
    <a href="users.php?role=client" class="<?= ($role_filter=='client')?'active':'' ?>">Clients</a>
</div>

<!-- Recherche -->
<div class="search-bar">
    <input type="text" id="search" placeholder="Rechercher par nom...">
</div>

<!-- Export / Imprimer -->
<div style="margin-top:10px; margin-bottom:10px;">
    <button onclick="exportTableToExcel('users-table', 'utilisateurs')" class="btn export"><i class="fas fa-file-excel"></i> Export Excel</button>
    <button onclick="window.print()" class="btn print"><i class="fas fa-print"></i> Imprimer</button>
</div>

<table id="users-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Rôle</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody id="users-body">
        <!-- Contenu chargé par AJAX -->
    </tbody>
</table>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

<script>
// Fonction export Excel
function exportTableToExcel(tableID, filename = ''){
    var downloadLink;
    var dataType = 'application/vnd.ms-excel';
    var tableSelect = document.getElementById(tableID);
    var tableHTML = tableSelect.outerHTML.replace(/ /g, '%20');
    filename = filename?filename+'.xls':'excel_data.xls';
    downloadLink = document.createElement("a");
    document.body.appendChild(downloadLink);
    if(navigator.msSaveOrOpenBlob){
        var blob = new Blob(['\ufeff', tableHTML], { type: dataType });
        navigator.msSaveOrOpenBlob(blob, filename);
    } else{
        downloadLink.href = 'data:' + dataType + ', ' + tableHTML;
        downloadLink.download = filename;
        downloadLink.click();
    }
}

// Recherche temps réel
const searchInput = document.getElementById('search');
const usersBody = document.getElementById('users-body');

function fetchUsers(){
    let search = searchInput.value;
    let role = "<?= $role_filter ?>";
    let url = `users-search.php?search=${encodeURIComponent(search)}&role=${encodeURIComponent(role)}`;
    fetch(url)
        .then(res => res.text())
        .then(data => { usersBody.innerHTML = data; });
}

// Requête à chaque frappe
searchInput.addEventListener('input', fetchUsers);

// Chargement initial
fetchUsers();
</script>

</body>
</html>
