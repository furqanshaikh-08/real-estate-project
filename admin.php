<?php
session_start();
include 'config.php';

// Security Check: Only admins allowed
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: admin_login.php");
    exit();
}

// 1. Fetch Stats
$user_count = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$prop_count = $pdo->query("SELECT COUNT(*) FROM properties")->fetchColumn();
$enq_count  = $pdo->query("SELECT COUNT(*) FROM enquiries")->fetchColumn();

// 2. Fetch Data for Tables
$users = $pdo->query("SELECT id, name, email, created_at FROM users ORDER BY id DESC")->fetchAll();
$properties = $pdo->query("SELECT id, title, price, location, category FROM properties ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel | Elite Estates</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .admin-container { padding: 100px 50px; background: #141414; min-height: 100vh; color: white; }
        .dashboard-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
        
        /* Stats Cards */
        .stats-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 50px; }
        .stat-box { background: #1f1f1f; padding: 25px; border-radius: 10px; border-bottom: 3px solid #e50914; }
        .stat-box h3 { color: #888; font-size: 14px; text-transform: uppercase; }
        .stat-box p { font-size: 2.5rem; font-weight: bold; margin-top: 10px; color: #fff; }

        /* Table Styling */
        .section-title { margin: 40px 0 20px; font-size: 1.8rem; color: #c7a17a; border-left: 5px solid #c7a17a; padding-left: 15px; }
        .admin-table { width: 100%; border-collapse: collapse; background: #1f1f1f; margin-bottom: 40px; }
        .admin-table th { background: #222; padding: 15px; text-align: left; color: #e50914; font-size: 12px; text-transform: uppercase; }
        .admin-table td { padding: 15px; border-bottom: 1px solid #333; color: #ccc; }
        .admin-table tr:hover { background: #282828; }

        .action-btn { padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 12px; font-weight: bold; }
        .delete-btn { background: #e50914; color: white; }
        .edit-btn { background: #3498db; color: white; margin-right: 5px; }
        .add-btn { background: #c7a17a; color: #141414; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="admin-container">
    <div class="dashboard-header">
        <h1>Admin Control Panel</h1>
        <a href="add_property.php" class="add-btn"><i class="fas fa-plus"></i> NEW PROPERTY</a>
    </div>

    <div class="stats-row">
        <div class="stat-box">
            <h3>Registered Users</h3>
            <p><?php echo $user_count; ?></p>
        </div>
        <div class="stat-box">
            <h3>Total Properties</h3>
            <p><?php echo $prop_count; ?></p>
        </div>
        <div class="stat-box">
            <h3>Total Enquiries</h3>
            <p><?php echo $enq_count; ?></p>
        </div>
    </div>

    <h2 class="section-title">User Management</h2>
    
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Joined Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($users as $user): ?>
            <tr>
                <td>#<?php echo $user['id']; ?></td>
                <td><strong><?php echo htmlspecialchars($user['name']); ?></strong></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                <td>
                    <a href="delete_user.php?id=<?php echo $user['id']; ?>" class="action-btn delete-btn" onclick="return confirm('Remove this user?')">Remove</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2 class="section-title">Property Listings</h2>
    
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Location</th>
                <th>Price</th>
                <th>Category</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($properties as $prop): ?>
            <tr>
                <td>#<?php echo $prop['id']; ?></td>
                <td><?php echo htmlspecialchars($prop['title']); ?></td>
                <td><?php echo htmlspecialchars($prop['location']); ?></td>
                <td>₹<?php echo number_format($prop['price']); ?></td>
                <td><span style="color: #c7a17a;"><?php echo strtoupper($prop['category']); ?></span></td>
                <td>
                    <a href="edit_property.php?id=<?php echo $prop['id']; ?>" class="action-btn edit-btn">Edit</a>
                    <a href="delete_property.php?id=<?php echo $prop['id']; ?>" class="action-btn delete-btn" onclick="return confirm('Delete this property?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>