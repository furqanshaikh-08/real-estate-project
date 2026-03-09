<?php
session_start();
include 'config.php';

// Security: Only admins allowed
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: admin_login.php");
    exit();
}

$message = '';
$id = $_GET['id'] ?? 0;

// 1. Fetch current property details
$stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ?");
$stmt->execute([$id]);
$property = $stmt->fetch();

if (!$property) {
    header("Location: admin.php");
    exit();
}

// 2. Handle the Update Logic
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $location = $_POST['location'];
    
    $image_string = $property['image']; // Default to old images
    
    if (!empty($_FILES['images']['name'][0])) {
        $uploaded_images = [];
        $upload_dir = 'uploads/';
        
        foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
            $file_name = time() . "_" . $_FILES['images']['name'][$key];
            if (move_uploaded_file($tmp_name, $upload_dir . $file_name)) {
                $uploaded_images[] = $file_name;
            }
        }
        if (!empty($uploaded_images)) {
            $image_string = implode(',', $uploaded_images);
        }
    }

    try {
        $sql = "UPDATE properties SET title=?, description=?, image=?, category=?, price=?, location=? WHERE id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$title, $description, $image_string, $category, $price, $location, $id]);
        
        $message = "Property updated successfully!";
        // Refresh local data for the form
        $property['title'] = $title;
        $property['description'] = $description;
        $property['category'] = $category;
        $property['price'] = $price;
        $property['location'] = $location;
        $property['image'] = $image_string;
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Property | Elite Estates</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<?php include 'header.php'; ?>

<main class="auth-wrapper" style="display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 50px 0;">
    <div class="auth-container" style="max-width: 800px; width: 90%;">
        <div class="auth-form">
            <h1 style="text-align: center;">Edit Listing #<?php echo $id; ?></h1>
            <p style="text-align: center; color: #aaa; margin-bottom: 30px;">Update Property Details</p>

            <?php if($message): ?>
                <div class="error-message" style="text-align: center; margin-bottom: 20px; background: rgba(46, 204, 113, 0.2); color: #2ecc71; padding: 10px; border-radius: 4px; border: 1px solid #2ecc71;">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form action="edit_property.php?id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
                
                <div class="form-group">
                    <label style="color: #737373; font-size: 14px;">Property Title</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($property['title']); ?>" required>
                </div>

                <div class="form-group">
                    <label style="color: #737373; font-size: 14px;">Description</label>
                    <textarea name="description" style="width: 100%; height: 150px; background: #333; color: white; border: none; padding: 15px; border-radius: 4px; margin-top: 5px;" required><?php echo htmlspecialchars($property['description']); ?></textarea>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label style="color: #737373; font-size: 14px;">Category</label>
                        <select name="category" style="width: 100%; padding: 15px; background: #333; color: white; border: none; border-radius: 4px; margin-top: 5px;">
                            <option value="Apartment" <?php if($property['category'] == 'Apartment') echo 'selected'; ?>>Apartment</option>
                            <option value="Villa" <?php if($property['category'] == 'Villa') echo 'selected'; ?>>Villa</option>
                            <option value="Land" <?php if($property['category'] == 'Land') echo 'selected'; ?>>Land</option>
                            <option value="Penthouse" <?php if($property['category'] == 'Penthouse') echo 'selected'; ?>>Penthouse</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label style="color: #737373; font-size: 14px;">Price</label>
                        <input type="text" name="price" value="<?php echo htmlspecialchars($property['price']); ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label style="color: #737373; font-size: 14px;">Location</label>
                    <input type="text" name="location" value="<?php echo htmlspecialchars($property['location']); ?>" required>
                </div>

                <div class="form-group">
                    <label style="color: #737373; font-size: 14px;">Update Images (Leave empty to keep current)</label>
                    <input type="file" name="images[]" multiple style="padding: 10px 0;">
                    
                    <div style="display: flex; gap: 10px; margin-top: 10px;">
                        <?php 
                        $imgs = explode(',', $property['image']);
                        foreach($imgs as $i): if(!empty($i)):
                        ?>
                            <img src="uploads/<?php echo trim($i); ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px; border: 1px solid #444;">
                        <?php endif; endforeach; ?>
                    </div>
                </div>

                <button type="submit" class="btn" style="margin-top: 20px;">Update Listing</button>
                
                <div style="text-align: center; margin-top: 20px;">
                    <a href="admin.php" style="color: #737373; text-decoration: none; font-size: 14px;">Cancel and Return to Dashboard</a>
                </div>
            </form>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>
</body>
</html>