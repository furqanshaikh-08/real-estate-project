<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    die("login_required");
}

$user_id = $_SESSION['user_id'];
$property_id = $_GET['id'] ?? 0;

// Check if already in list
$stmt = $pdo->prepare("SELECT id FROM wishlist WHERE user_id = ? AND property_id = ?");
$stmt->execute([$user_id, $property_id]);
$exists = $stmt->fetch();

if (isset($_GET['action']) && $_GET['action'] == 'remove') {
    // Force Remove (Double Click Action)
    $stmt = $pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND property_id = ?");
    $stmt->execute([$user_id, $property_id]);
    echo "removed";
} else {
    if ($exists) {
        // Already exists message trigger
        echo "already_exists";
    } else {
        // Add to list
        $stmt = $pdo->prepare("INSERT INTO wishlist (user_id, property_id) VALUES (?, ?)");
        $stmt->execute([$user_id, $property_id]);
        echo "added";
    }
}
?>