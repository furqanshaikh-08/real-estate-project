<?php
session_start();
include 'config.php';

// Security: Only admins should be able to delete
if (!isset($_SESSION['is_admin'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'] ?? 0;

if ($id > 0) {
    // 1. Get the image filenames first
    $stmt = $pdo->prepare("SELECT image FROM properties WHERE id = ?");
    $stmt->execute([$id]);
    $property = $stmt->fetch();

    if ($property) {
        // 2. Explode the comma-separated string
        $images = explode(',', $property['image']);

        foreach ($images as $img) {
            $filePath = 'uploads/' . trim($img);
            
            // 3. Delete the physical file if it exists
            if (file_exists($filePath) && !empty($img)) {
                unlink($filePath);
            }
        }

        // 4. Finally, delete the database record
        $delStmt = $pdo->prepare("DELETE FROM properties WHERE id = ?");
        $delStmt->execute([$id]);

        $_SESSION['msg'] = "Property and associated images deleted successfully.";
    }
}

header("Location: admin.php");
exit();