<?php
session_start();
include "config.php";

$id = $_GET['id'] ?? 0;

// 1. Security & Data Fetching
if (isset($_SESSION['user_id']) || isset($_SESSION['is_admin'])) {
    include 'header.php';

    $stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ?");
    $stmt->execute([$id]);
    $property = $stmt->fetch();

    if (!$property) {
        header("Location: browse.php");
        exit();
    }

    $images = explode(',', $property['image']);
} else {
    header("Location: login.php");
    exit();
}
?>

<main class="property-detail-container">
    <div class="detail-hero-bg" id="heroBg" style="background-image: url('uploads/<?php echo trim($images[0]); ?>');"></div>

    <div class="detail-layout">
        <div class="detail-main-card">

            <div class="property-gallery">
                <div class="gallery-scroll">
                    <?php foreach ($images as $index => $img): ?>
                        <div class="gallery-item">
                            <a href="gallery.php?id=<?php echo $id; ?>&img=<?php echo $index; ?>">
                                <img src="uploads/<?php echo trim($img); ?>" alt="View in Gallery">
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="detail-header">
                <div class="detail-title-box">
                    <p class="category-text"><?php echo strtoupper($property['category'] ?? 'PREMIUM LISTING'); ?></p>
                    <h1 class="luxury-title"><?php echo htmlspecialchars($property['title']); ?></h1>
                    <p class="location-text"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($property['location']); ?></p>
                </div>
                <div class="detail-price-tag">₹<?php echo number_format($property['price']); ?></div>
            </div>

            <div class="description-box">
                <p class="description-text"><?php echo nl2br(htmlspecialchars($property['description'])); ?></p>
            </div>

            <div class="detail-actions">
                <a href="contact_agent.php?id=<?php echo $property['id']; ?>" class="btn-contact">CONTACT AGENT</a>
                <a href="javascript:void(0)" id="wishlistBtn" class="btn-wishlist" 
                   onclick="handleWishlistClick(<?php echo $property['id']; ?>)" 
                   ondblclick="handleWishlistRemove(<?php echo $property['id']; ?>)">
                    <i class="fas fa-heart"></i> <span id="wishlistText">SAVE TO LIST</span>
                </a>
            </div>
        </div>
    </div>
</main>

<script>
    // Wishlist Logic
    let clickTimer = null;
    function handleWishlistClick(id) {
        if (clickTimer !== null) return;
        clickTimer = setTimeout(() => {
            fetch(`toggle_wishlist.php?id=${id}`).then(res => res.text()).then(data => {
                const text = document.getElementById('wishlistText');
                const btn = document.getElementById('wishlistBtn');
                if (data.trim() === "already_exists") {
                    const old = text.innerText;
                    text.innerText = "ALREADY IN LIST";
                    btn.classList.add('btn-shake');
                    setTimeout(() => { text.innerText = old; btn.classList.remove('btn-shake'); }, 2000);
                } else if (data.trim() === "added") {
                    text.innerText = "ADDED TO LIST";
                    btn.style.background = "rgba(199, 161, 122, 0.2)";
                }
            });
            clickTimer = null;
        }, 250);
    }

    function handleWishlistRemove(id) {
        clearTimeout(clickTimer);
        clickTimer = null;
        fetch(`toggle_wishlist.php?id=${id}&action=remove`).then(res => res.text()).then(data => {
            if (data.trim() === "removed") {
                document.getElementById('wishlistText').innerText = "REMOVED FROM LIST";
                document.getElementById('wishlistBtn').style.background = "transparent";
                setTimeout(() => { document.getElementById('wishlistText').innerText = "SAVE TO LIST"; }, 2000);
            }
        });
    }
</script>

<?php include 'footer.php'; ?>