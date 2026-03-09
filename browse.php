<?php
session_start();
include 'config.php';

// 1. Security Check: Redirect to login if the user isn't signed in
if (!isset($_SESSION['user_id']) && !isset($_SESSION['is_admin'])) {
    header("Location: login.php");
    exit();
}

// 2. Database Fetch: Get properties with newest first
try {
    $stmt = $pdo->query("SELECT * FROM properties ORDER BY id DESC LIMIT 20");
    $properties = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<?php include 'header.php'; ?>

<main class="browse-container">

    <section class="hero-banner" style="background-image: linear-gradient(to bottom, rgba(0,0,0,0) 0%, #141414 90%), url('uploads/hero-bg.jpg');">
        <div class="hero-content">
            <h1>Featured Property</h1>
            <p>Experience luxury like never before. Exclusive listings for members only.</p>
        </div>
    </section>

    <div class="movie-rows">
        <h2 class="row-title">Featured Properties</h2>
        <div class="property-grid">
            <?php if (!empty($properties)): ?>
                <?php foreach ($properties as $property): 
                    
                    // FIX START: Convert the database string back to an array
                    $images_array = explode(',', $property['image']);
                    
                    // Define the cover image: Use the first image in the array.
                    // We trim() just in case there are accidental spaces.
                    $cover_image = trim($images_array[0]); 
                    // FIX END
                ?>

                    <div class="property-card">
                        <div class="image-wrapper">
                            <img src="uploads/<?php echo htmlspecialchars($cover_image); ?>" class="property-image" alt="Property Cover">
                            <span class="category-badge"><?php echo htmlspecialchars($property['category'] ?? 'Real Estate'); ?></span>
                        </div>

                        <div class="property-details">
                            <div class="property-header">
                                <span class="property-price">₹<?php echo number_format($property['price']); ?></span>
                                <span class="wishlist-icon"><i class="far fa-heart"></i></span>
                            </div>

                            <h3 class="property-title"><?php echo htmlspecialchars($property['title']); ?></h3>

                            <div class="property-meta">
                                <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($property['location']); ?></p>
                            </div>
                       <a href="card.php?id=<?php echo $property['id']; ?>" class="btn-card-action">
                                View Details <i class="fas fa-chevron-right"></i>
                            </a>
                        </div>
                    </div>

                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <p>No properties found. Go to your <a href="admin.php">Admin Panel</a> to upload listings.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>