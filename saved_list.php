<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch saved properties by joining the wishlist and properties tables
$query = "SELECT p.* FROM properties p 
          JOIN wishlist w ON p.id = w.property_id 
          WHERE w.user_id = ? 
          ORDER BY w.saved_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute([$user_id]);
$saved_items = $stmt->fetchAll();

include 'header.php';
?>

<main class="browse-container" style="padding-top: 100px; min-height: 100vh;">
    <div style="padding: 0 50px;">
        <h1 style="font-size: 2.5rem; margin-bottom: 10px;">My Saved List</h1>
        <p style="color: #8892b0; margin-bottom: 40px;">Properties you are interested in.</p>

        <?php if (empty($saved_items)): ?>
            <div style="text-align: center; padding: 100px 0;">
                <i class="far fa-heart" style="font-size: 4rem; color: #233554; margin-bottom: 20px;"></i>
                <p style="color: #8892b0;">Your list is empty. Start exploring buildings!</p>
                <a href="browse.php" class="btn" style="display: inline-block; width: auto; margin-top: 20px; padding: 10px 30px;">Browse Now</a>
            </div>
        <?php else: ?>
            <div class="property-grid">
                <?php foreach ($saved_items as $item): 
                    $img = explode(',', $item['image'])[0]; 
                ?>
                    <div class="property-card">
                        <div class="image-wrapper">
                            <img src="uploads/<?php echo trim($img); ?>" class="property-image">
                            <a href="toggle_wishlist.php?id=<?php echo $item['id']; ?>" class="category-badge" style="background: #e50914; color: white;">REMOVE</a>
                        </div>
                        <div class="property-details">
                            <span class="property-price">₹<?php echo number_format($item['price']); ?></span>
                            <h3 class="property-title"><?php echo htmlspecialchars($item['title']); ?></h3>
                            <a href="card.php?id=<?php echo $item['id']; ?>" class="btn-card-action">View Property</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include 'footer.php'; ?>