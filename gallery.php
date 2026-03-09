<?php
session_start();
include "config.php";

$id = $_GET['id'] ?? 0;
$current_index = isset($_GET['img']) ? (int)$_GET['img'] : 0;

if (!isset($_SESSION['user_id']) && !isset($_SESSION['is_admin'])) {
    header("Location: login.php");
    exit();
}

// Fetch property to get the image string
$stmt = $pdo->prepare("SELECT title, image FROM properties WHERE id = ?");
$stmt->execute([$id]);
$property = $stmt->fetch();

if (!$property) {
    header("Location: browse.php");
    exit();
}

$images = explode(',', $property['image']);
$total_images = count($images);

// Navigation Logic
$prev = ($current_index > 0) ? $current_index - 1 : $total_images - 1;
$next = ($current_index < $total_images - 1) ? $current_index + 1 : 0;

include 'header.php';
?>

<style>
    .gallery-view-container {
        background-color: #0a0a0a;
        min-height: 90vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 100px 20px 50px;
    }

    .gallery-viewer {
        position: relative;
        max-width: 1200px;
        width: 100%;
        height: 70vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #111;
        border: 1px solid #222;
        border-radius: 8px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.8);
        overflow: hidden;
    }

    .gallery-viewer img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .nav-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(199, 161, 122, 0.1);
        border: 1px solid #c7a17a;
        color: #c7a17a;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        cursor: pointer;
        transition: 0.3s;
        z-index: 10;
        text-decoration: none;
    }

    .nav-btn:hover {
        background: #c7a17a;
        color: #000;
        box-shadow: 0 0 20px rgba(199, 161, 122, 0.4);
    }

    .prev-btn { left: 30px; }
    .next-btn { right: 30px; }

    .gallery-info {
        margin-top: 30px;
        text-align: center;
    }

    .gallery-info h2 {
        color: #fff;
        font-weight: 900;
        letter-spacing: -1px;
    }

    .img-counter {
        color: #c7a17a;
        font-weight: bold;
        margin-top: 10px;
    }

    .back-btn {
        margin-top: 20px;
        display: inline-block;
        color: #888;
        text-decoration: none;
        font-size: 14px;
        transition: 0.3s;
    }

    .back-btn:hover { color: #fff; }
</style>

<main class="gallery-view-container">
    <div class="gallery-viewer">
        <a href="gallery.php?id=<?php echo $id; ?>&img=<?php echo $prev; ?>" class="nav-btn prev-btn">
            <i class="fas fa-chevron-left"></i>
        </a>

        <img src="uploads/<?php echo trim($images[$current_index]); ?>" alt="Property Image">

        <a href="gallery.php?id=<?php echo $id; ?>&img=<?php echo $next; ?>" class="nav-btn next-btn">
            <i class="fas fa-chevron-right"></i>
        </a>
    </div>

    <div class="gallery-info">
        <h2><?php echo htmlspecialchars($property['title']); ?></h2>
        <p class="img-counter">IMAGE <?php echo $current_index + 1; ?> OF <?php echo $total_images; ?></p>
        <a href="card.php?id=<?php echo $id; ?>" class="back-btn">
            <i class="fas fa-arrow-left"></i> BACK TO PROPERTY
        </a>
    </div>
</main>

<?php include 'footer.php'; ?>