<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

include("../config/db.php");

/* =========================
   Catégories
========================= */
$cats = $conn->query("SELECT * FROM categories");

/* =========================
   Filtres recherche + catégorie
========================= */
$search = $_GET['search'] ?? '';
$cat = $_GET['cat'] ?? '';

$where = "WHERE 1";

if(!empty($search)){
    $search = $conn->real_escape_string($search);
    $where .= " AND a.nom LIKE '%$search%'";
}

if(!empty($cat) && is_numeric($cat)){
    $cat = (int)$cat;
    $where .= " AND a.categorie_id = $cat";
}

/* =========================
   Articles
========================= */
$res = $conn->query("
    SELECT a.*, c.nom AS categorie
    FROM articles a
    LEFT JOIN categories c ON a.categorie_id = c.id
    $where
");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Boutique</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../assets/js/script.js" defer></script>
</head>

<body>

<!-- by LABLACK touhami -->

<div class="nav">
    <a href="panier.php"><i class="fas fa-shopping-cart"></i> Panier</a>
    <a href="messages.php"><i class="fas fa-envelope"></i> Messages</a>
    <a href="profile.php"><i class="fas fa-user"></i> Mon profil</a>
    <a href="../auth/logout.php"><i class="fas fa-right-from-bracket"></i> Déconnexion</a>
</div>

<h2>Nos articles</h2>

<!-- Recherche -->
<form method="GET" class="search-bar">
    <input type="text" name="search" placeholder="Rechercher un article..."
           value="<?= htmlspecialchars($search) ?>">
    <button type="submit"><i class="fas fa-search"></i></button>
</form>

<!-- Catégories -->
<div class="categories">
    <a href="index.php" class="cat-btn <?= empty($cat) ? 'active' : '' ?>">
        <span>Tous</span>
    </a>

    <?php while($c = $cats->fetch_assoc()){ ?>
        <a href="index.php?cat=<?= $c['id'] ?>"
           class="cat-btn <?= ($cat == $c['id']) ? 'active' : '' ?>">
            <span><?= htmlspecialchars($c['nom']) ?></span>
        </a>
    <?php } ?>
</div>

<!-- Articles -->
<div class="articles-container">

<?php if($res->num_rows > 0){ ?>
    <?php while($a = $res->fetch_assoc()){ ?>
        <div class="article">

            <h3><?= htmlspecialchars($a['nom']) ?></h3>
            <small><?= htmlspecialchars($a['categorie']) ?></small>

            <?php if(!empty($a['image'])){ ?>
                <img src="../assets/images/<?= htmlspecialchars($a['image']) ?>"
                     alt="<?= htmlspecialchars($a['nom']) ?>"
                     class="article-img">
            <?php } ?>

            <p><?= htmlspecialchars($a['description']) ?></p>

            <p class="price"><?= $a['prix'] ?> DA</p>

            <div class="article-actions">
                <a href="detail.php?id=<?= $a['id'] ?>" class="cat-btn">
                    <i class="fas fa-eye"></i> Détails
                </a>

                <a href="panier.php?action=add&id=<?= $a['id'] ?>"
                   class="btn primary"
                   onclick="showToast('Ajouté au panier 🛒')">
                    <i class="fas fa-cart-plus"></i>
                </a>
            </div>

        </div>
    <?php } ?>
<?php } else { ?>
    <p style="text-align:center;margin-top:30px;">Aucun article trouvé.</p>
<?php } ?>

</div>

<!-- UX ELEMENTS -->
<div id="loader" class="loader"></div>
<div id="toast"></div>

</body>
</html>
