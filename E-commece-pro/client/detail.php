<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

include("../config/db.php");

// Vérifier l'ID de l'article passé en GET
$id = $_GET['id'] ?? null;
if(!$id || !is_numeric($id)){
    die("Article introuvable");
}

// Récupérer l'article
$stmt = $conn->prepare("
    SELECT a.*, c.nom AS categorie 
    FROM articles a
    LEFT JOIN categories c ON a.categorie_id = c.id
    WHERE a.id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows == 0){
    die("Article introuvable");
}

$article = $res->fetch_assoc();

// Récupérer les images secondaires
$images_res = $conn->query("SELECT * FROM article_images WHERE article_id = $id");
$images = $images_res->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Détails - <?= htmlspecialchars($article['nom']) ?></title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
/* Conteneur général */
.detail-container {
    max-width: 900px;
    margin: 20px auto;
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 8px 18px rgba(0,0,0,0.08);
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

/* Images */
.detail-images {
    flex: 1;
    min-width: 250px;
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.main-img {
    width: 100%;
    max-height: 400px;
    object-fit: contain;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}

/* Carrousel scrollable */
.image-carousel {
    display: flex;
    gap: 10px;
    
    overflow-x: auto;
    padding-bottom: 10px;
}

.image-carousel::-webkit-scrollbar {
    height: 8px;
}

.image-carousel::-webkit-scrollbar-thumb {
    background: #4facfe;
    border-radius: 4px;
}

.carousel-img {
    flex: 0 0 auto;
    width: 120px;
    height: 100px;
    object-fit: cover;
    border-radius: 8px;
    cursor: pointer;
    transition: transform 0.3s, box-shadow 0.3s;
}

.carousel-img:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

/* Infos article */
.detail-info {
    flex: 2;
    min-width: 250px;
}

.detail-info h2 {
    margin-bottom: 10px;
}

.detail-info p {
    margin-bottom: 12px;
    line-height: 1.6;
}

.detail-info .price {
    color: #e63946;
    font-weight: bold;
    font-size: 20px;
    margin-bottom: 15px;
}

.detail-info button {
    padding: 10px 18px;
    border-radius: 8px;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    color: #fff;
    border: none;
    cursor: pointer;
    transition: 0.3s;
}

.detail-info button:hover {
    background: linear-gradient(135deg, #43e97b, #38f9d7);
}

/* Navigation */
.nav {
    display: flex;
    gap: 15px;
    padding: 15px 0;
    font-weight: bold;
}
.nav a {
    color: #fff;
    background: linear-gradient(90deg, #4facfe 0%, #00f2fe 100%);
    padding: 8px 12px;
    border-radius: 6px;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 5px;
    transition: 0.3s;
}
.nav a:hover {
    background: linear-gradient(90deg, #43e97b 0%, #38f9d7 100%);
}

/* Responsive */
@media (max-width: 768px){
    .detail-container {
        flex-direction: column;
    }
    .main-img {
        max-height: 300px;
    }
    .carousel-img {
        width: 80px;
        height: 60px;
    }
}
</style>
</head>
<body>

<div class="nav">
    <a href="index.php"><i class="fas fa-arrow-left"></i> Retour</a>
    <a href="panier.php"><i class="fas fa-shopping-cart"></i> Panier</a>
    <a href="messages.php"><i class="fas fa-envelope"></i> Messages</a>
</div>

<div class="detail-container">
    <div class="detail-images">
        <!-- Photo principale -->
        <?php if(!empty($article['image'])): ?>
            <img src="../assets/images/<?= htmlspecialchars($article['image']) ?>" 
                 alt="<?= htmlspecialchars($article['nom']) ?>" class="main-img">
        <?php endif; ?>

        <!-- Carrousel photos secondaires -->
        <?php if(!empty($images)): ?>
            <h4>Autres photos :</h4>
            <div class="image-carousel">
                <?php foreach($images as $img): ?>
                    <img src="../assets/images/<?= htmlspecialchars($img['filename']) ?>" 
                         alt="<?= htmlspecialchars($article['nom']) ?>" 
                         class="carousel-img">
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="detail-info">
        <h2><?= htmlspecialchars($article['nom']) ?></h2>
        <p><b>Catégorie :</b> <?= htmlspecialchars($article['categorie']) ?></p>
        <p class="price"><?= $article['prix'] ?> DA</p>
        <p><?= nl2br(htmlspecialchars($article['description'])) ?></p>

        <form action="panier.php" method="GET">
            <input type="hidden" name="id" value="<?= $article['id'] ?>">
            <button type="submit"><i class="fas fa-cart-plus"></i> Ajouter au panier</button>
        </form>
    </div>
</div>

<!-- JS pour changer la photo principale au clic -->
<script>
const mainImg = document.querySelector('.main-img');
const thumbnails = document.querySelectorAll('.carousel-img');

thumbnails.forEach(img => {
    img.addEventListener('click', () => {
        mainImg.src = img.src;
    });
});
</script>

</body>
</html>
