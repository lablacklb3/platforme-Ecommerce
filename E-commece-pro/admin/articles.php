<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role']!='admin'){
    die("Accès refusé");
}

include("../config/db.php");

/* =========================
   Récupérer catégories
========================= */
$cats = $conn->query("SELECT * FROM categories");

/* =========================
   SUPPRESSION ARTICLE
========================= */
if(isset($_GET['delete'])){
    $id = (int) $_GET['delete'];

    // récupérer images secondaires
    $imgs = $conn->query("SELECT filename FROM article_images WHERE article_id=$id");
    while($img = $imgs->fetch_assoc()){
        @unlink("../assets/images/".$img['filename']);
    }

    // supprimer images secondaires DB
    $conn->query("DELETE FROM article_images WHERE article_id=$id");

    // récupérer image principale
    $resImg = $conn->query("SELECT image FROM articles WHERE id=$id");
    if($row = $resImg->fetch_assoc()){
        if($row['image']){
            @unlink("../assets/images/".$row['image']);
        }
    }

    // supprimer article
    $conn->query("DELETE FROM articles WHERE id=$id");

    header("Location: articles.php?deleted=1");
    exit;
}

/* =========================
   AJOUT ARTICLE
========================= */
if(isset($_POST['add'])){
    $nom  = $_POST['nom'];
    $desc = $_POST['desc'];
    $prix = $_POST['prix'];
    $cat  = $_POST['categorie_id'];

    // image principale
    $image = null;
    if($_FILES['image']['error'] == 0){
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image = uniqid().".".$ext;
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/".$image);
    }

    $stmt = $conn->prepare("
        INSERT INTO articles (nom, description, prix, image, categorie_id)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("ssdsi", $nom, $desc, $prix, $image, $cat);
    $stmt->execute();
    $article_id = $stmt->insert_id;

    // images secondaires
    if(isset($_FILES['images'])){
        foreach($_FILES['images']['name'] as $k=>$v){
            if($_FILES['images']['error'][$k] == 0){
                $ext = pathinfo($_FILES['images']['name'][$k], PATHINFO_EXTENSION);
                $name = uniqid().".".$ext;
                move_uploaded_file($_FILES['images']['tmp_name'][$k], "../assets/images/".$name);

                $stmt2 = $conn->prepare("
                    INSERT INTO article_images (article_id, filename)
                    VALUES (?, ?)
                ");
                $stmt2->bind_param("is", $article_id, $name);
                $stmt2->execute();
            }
        }
    }

    header("Location: articles.php?added=1");
    exit;
}

/* =========================
   Récupérer articles
========================= */
$res = $conn->query("
    SELECT a.*, c.nom AS categorie
    FROM articles a
    LEFT JOIN categories c ON a.categorie_id = c.id
    ORDER BY a.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Articles</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div class="nav">
    <a href="dashboard.php" class="cat-btn">
        <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>
    <a href="categories.php" class="cat-btn">
        <i class="fas fa-tags"></i> Catégories
    </a>
    <a href="articles.php" class="cat-btn">
        <i class="fas fa-box"></i> Articles
    </a>
    <a href="dashboard.php" class="cat-btn">
    <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>
    <a href="stock.php" class="cat-btn" >
        <i class="fas fa-warehouse"></i> Gérer le stock
    </a>


    <a href="commandes.php" class="cat-btn">
        <i class="fas fa-shopping-cart"></i> Commandes
    </a>
   
    <a href="users.php" class="cat-btn">
        <i class="fas fa-users"></i> Gestion des utilisateurs
    </a>
</div>

    <a href="messages.php" class="cat-btn">
        <i class="fas fa-envelope"></i> Messages
    </a>
    <a href="../auth/logout.php" class="cat-btn">
        <i class="fas fa-right-from-bracket"></i> Déconnexion
    </a>
</div>


<h2>Ajouter un article</h2>

<form method="POST" enctype="multipart/form-data">
    <input name="nom" placeholder="Nom" required>
    <textarea name="desc" placeholder="Description" required></textarea>
    <input type="number" step="0.01" name="prix" placeholder="Prix" required>

    <select name="categorie_id" required>
        <option value="">-- Catégorie --</option>
        <?php while($c=$cats->fetch_assoc()){ ?>
            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nom']) ?></option>
        <?php } ?>
    </select>

    <label>Photo principale</label>
    <input type="file" name="image" required>

    <label>Photos secondaires</label>
    <input type="file" name="images[]" multiple>

    <button type="submit" name="add">
        <i class="fas fa-plus"></i> Ajouter
    </button>
</form>

<h2>Articles existants</h2>

<?php while($a=$res->fetch_assoc()){ ?>
<div class="article">
    <h3><?= htmlspecialchars($a['nom']) ?></h3>
    <p><b>Catégorie :</b> <?= htmlspecialchars($a['categorie']) ?></p>
    <p><?= htmlspecialchars($a['description']) ?></p>
    <p class="price"><?= $a['prix'] ?> DA</p>

    <?php if($a['image']){ ?>
        <img src="../assets/images/<?= $a['image'] ?>" class="article-img">
    <?php } ?>

    <button class="btn-delete"
        onclick="confirmDelete(<?= $a['id'] ?>)">
        <i class="fas fa-trash"></i> Supprimer
    </button>
</div>
<?php } ?>

<!-- LOADER + TOAST -->
<div id="loader" class="loader"></div>
<div id="toast"></div>

<script src="../assets/js/script.js"></script>

<script>
function confirmDelete(id){
    Swal.fire({
        title: "Supprimer cet article ?",
        text: "Cette action est irréversible",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Oui, supprimer",
        cancelButtonText: "Annuler"
    }).then((result) => {
        if(result.isConfirmed){
            showLoader();
            window.location = "articles.php?delete=" + id;
        }
    });
}

// Toast auto
<?php if(isset($_GET['deleted'])){ ?>
showToast("Article supprimé ✅");
<?php } ?>

<?php if(isset($_GET['added'])){ ?>
showToast("Article ajouté ✅");
<?php } ?>
</script>

</body>
</html>
