<?php
session_start();
include "config.php";

// 1. Security Guard: Only allow logged-in admins to delete data
if (!isset($_SESSION['is_admin'])) {
    // Redirect unauthorized users to login
    header("Location: login.php");
    exit();
}

// 2. Get the ID from the URL (e.g., delete_enquiry.php?id=5)
$id = $_GET['id'] ?? 0;

if ($id > 0) {
    try {
        // 3. Prepare and Execute the Delete Statement
        $stmt = $pdo->prepare("DELETE FROM enquiries WHERE id = ?");
        $result = $stmt->execute([$id]);

        if ($result) {
            // Success: Optional session message
            $_SESSION['admin_msg'] = "Enquiry deleted successfully.";
        }
    } catch (PDOException $e) {
        // Handle potential errors (like foreign key constraints)
        $_SESSION['admin_error'] = "Error deleting enquiry: " . $e->getMessage();
    }
}

// 4. Always redirect back to the enquiries list
header("Location: admin_enquiries.php");
exit();