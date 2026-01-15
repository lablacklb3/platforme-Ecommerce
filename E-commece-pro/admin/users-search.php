<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    die("Accès refusé");
}
include("../config/db.php");

$search = $_GET['search'] ?? '';
$role_filter = $_GET['role'] ?? '';

$where = [];
if(!empty($role_filter)){
    $role_filter = $conn->real_escape_string($role_filter);
    $where[] = "role='$role_filter'";
}
if(!empty($search)){
    $search = $conn->real_escape_string($search);
    $where[] = "nom LIKE '%$search%'";
}
$whereSQL = '';
if(count($where) > 0){
    $whereSQL = 'WHERE ' . implode(' AND ', $where);
}

$res = $conn->query("SELECT id, nom, email, role FROM users $whereSQL ORDER BY id DESC");

if($res->num_rows > 0){
    while($u = $res->fetch_assoc()){
        echo '<tr>
                <td>'.$u['id'].'</td>
                <td>'.htmlspecialchars($u['nom']).'</td>
                <td>'.htmlspecialchars($u['email']).'</td>
                <td>'.htmlspecialchars($u['role']).'</td>
                <td>
                    <a href="edit-user.php?id='.$u['id'].'" class="btn edit"><i class="fas fa-edit"></i> Éditer</a>
                    <a href="users.php?delete='.$u['id'].'" class="btn delete" onclick="return confirm(\'Voulez-vous vraiment supprimer cet utilisateur ?\');"><i class="fas fa-trash"></i> Supprimer</a>
                </td>
              </tr>';
    }
} else {
    echo '<tr><td colspan="5">Aucun utilisateur trouvé.</td></tr>';
}
