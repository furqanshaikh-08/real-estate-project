<?php
session_start();
include 'config.php';
include 'header.php';

$search = isset($_GET['query']) ? $_GET['query'] : '';
$results = [];

if ($search != '') {
    // Search by title, location, or category
    $stmt = $pdo->prepare("SELECT * FROM properties WHERE title LIKE ? OR location LIKE ? OR category LIKE ?");
    $stmt->execute(["%$search%", "%$search%", "%$search%"]);
    $results = $stmt->fetchAll();
}
?>

<main style="margin-top: 80px; padding: 50px; color: white; min-height: 100vh; background: #0a0a0a;">
    
    <div style="border-left: 4px solid #c7a17a; padding-left: 15px; margin-bottom: 40px;">
        <h2 style="font-weight: 900; letter-spacing: -1px; margin: 0;">Search Results</h2>
        <p style="color: #c7a17a; margin: 5px 0 0 0;">Found <?php echo count($results); ?> listings for "<?php echo htmlspecialchars($search); ?>"</p>
    </div>

    <?php if(count($results) > 0): ?>
        <div class="property-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 30px;">
            <?php foreach($results as $property): 
                // FIX: Get only the first image from the comma-separated list
                $images = explode(',', $property['image']);
                $thumbnail = trim($images[0]);
            ?>
                <div class="property-item" style="background: #141414; border-radius: 12px; overflow: hidden; transition: 0.3s; border: 1px solid #222;">
                    
                    <div style="position: relative; height: 200px; overflow: hidden;">
                        <img src="uploads/<?php echo $thumbnail; ?>" 
                             style="width: 100%; height: 100%; object-fit: cover;"
                             onerror="this.src='https://via.placeholder.com/400x200?text=No+Image+Found'">
                        
                        <div style="position: absolute; top: 10px; left: 10px; background: rgba(199, 161, 122, 0.9); color: black; padding: 4px 10px; font-size: 10px; font-weight: bold; border-radius: 4px; text-transform: uppercase;">
                            <?php echo htmlspecialchars($property['category']); ?>
                        </div>
                    </div>

                    <div style="padding: 20px;">
                        <h3 style="margin: 0 0 10px 0; font-size: 1.2rem;"><?php echo htmlspecialchars($property['title']); ?></h3>
                        
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                            <p style="color: #c7a17a; font-weight: bold; font-size: 1.1rem; margin: 0;">
                                ₹<?php echo number_format($property['price']); ?>
                            </p>
                            <p style="font-size: 0.75rem; color: #888; margin: 0;">
                                <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($property['location']); ?>
                            </p>
                        </div>

                        <a href="card.php?id=<?php echo $property['id']; ?>" 
                           style="display: block; text-align: center; background: #c7a17a; color: black; text-decoration: none; padding: 10px; border-radius: 4px; font-weight: bold; font-size: 0.9rem; transition: 0.3s;"
                           onmouseover="this.style.background='#e5c9a7'"
                           onmouseout="this.style.background='#c7a17a'">
                            VIEW PROPERTY
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div style="text-align: center; padding: 100px 0;">
            <i class="fas fa-search" style="font-size: 3rem; color: #333; margin-bottom: 20px;"></i>
            <p style="color: #777; font-size: 1.2rem;">No properties found matching your criteria.</p>
            <a href="browse.php" style="color: #c7a17a; text-decoration: none; font-weight: bold;">Return to Browse</a>
        </div>
    <?php endif; ?>
</main>

<?php include 'footer.php'; ?>