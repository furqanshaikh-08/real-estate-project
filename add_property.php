<?php
session_start();
include 'config.php';

// Security: Only admins can add properties
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: admin_login.php");
    exit();
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $price = $_POST['price']; // Stored as varchar per your schema
    $location = $_POST['location'];
    $video_tour = $_POST['video_tour']; // New field for video link
    
    // Handle Image Uploads
    $uploaded_images = [];
    $upload_dir = 'uploads/';
    
    if (!empty($_FILES['images']['name'][0])) {
        foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
            $file_name = time() . "_" . $_FILES['images']['name'][$key];
            $target_file = $upload_dir . basename($file_name);
            
            if (move_uploaded_file($tmp_name, $target_file)) {
                $uploaded_images[] = $file_name;
            }
        }
    }
    
    // Join image names into one string
    $image_string = implode(',', $uploaded_images);

    try {
        $sql = "INSERT INTO properties (title, description, image, category, price, location) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$title, $description, $image_string, $category, $price, $location]);
        
        $message = "<div style='color: #2ecc71; text-align: center; margin-bottom: 20px;'>✓ Property '{$title}' added successfully!</div>";
    } catch (PDOException $e) {
        $message = "<div style='color: #e50914; text-align: center; margin-bottom: 20px;'>Error: " . $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Listing | Elite Estates</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .form-wrapper { padding: 100px 20px; background: #141414; min-height: 100vh; display: flex; justify-content: center; }
        .form-card { background: #1f1f1f; width: 100%; max-width: 800px; padding: 40px; border-radius: 8px; border: 1px solid #333; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .full { grid-column: span 2; }
        label { display: block; margin-bottom: 8px; color: #888; font-size: 13px; text-transform: uppercase; }
        input, select, textarea { width: 100%; padding: 12px; background: #141414; border: 1px solid #333; color: #fff; border-radius: 4px; }
        input:focus { border-color: #c7a17a; outline: none; }
        .btn-submit { background: #c7a17a; color: #000; padding: 15px; border: none; width: 100%; font-weight: bold; cursor: pointer; margin-top: 20px; }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="form-wrapper">
    <div class="form-card">
        <h2 style="color: #fff; margin-bottom: 5px;">New Property Listing</h2>
        <p style="color: #666; margin-bottom: 30px;">Complete the form below to update the public catalog.</p>

        <?php echo $message; ?>

        <form action="add_property.php" method="POST" enctype="multipart/form-data">
            <div class="form-grid">
                <div class="full">
                    <label>Property Title</label>
                    <input type="text" name="title" required placeholder="e.g. Skyline Luxury Apartment">
                </div>

                <div class="full">
                    <label>Description</label>
                    <textarea name="description" rows="4" required placeholder="Describe features, amenities, etc."></textarea>
                </div>

                <div>
                    <label>Category</label>
                    <select name="category">
                        <option value="House">House</option>
                        <option value="Apartment">Apartment</option>
                        <option value="Land">Land</option>
                    </select>
                </div>

                <div>
                    <label>Price</label>
                    <input type="text" name="price" required placeholder="e.g. ₹5,00,000">
                </div>

                <div>
                    <label>Location</label>
                    <input type="text" name="location" required placeholder="e.g. Pune, Mumbai">
                </div>
               <div class="full">
                    <label>Property Images (Select one or more)</label>
                    <input type="file" name="images[]" multiple required>
                </div>
            </div>

            <button type="submit" class="btn-submit">PUBLISH PROPERTY</button>
        </form>
    </div>
</div>

</body>
</html>