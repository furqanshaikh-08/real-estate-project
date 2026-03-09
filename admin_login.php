<?php
session_start();
include 'config.php';

if(isset($_SESSION['is_admin'])) {
    header("Location: admin.php");
    exit();
}

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    try {
        // Query the database to find the admin
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ? AND password = ?");
        $stmt->execute([$email, $password]);
        $admin = $stmt->fetch();

        if($admin) {
            $_SESSION['user_id'] = $admin['id']; 
            $_SESSION['user_name'] = "Administrator";
            $_SESSION['is_admin'] = true;
            
            header("Location: admin.php");
            exit();
        } else {
            $error = "Invalid Admin Credentials";
        }
    } catch (PDOException $e) {
        $error = "Database error. Please try again later.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Elite Estates</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body style="background-image: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1350&q=80'); background-size: cover; background-position: center;">

    <div style="position: absolute; top: 30px; left: 50px; z-index: 10;">
        <a href="browse.php" class="btn-info" style="text-decoration: none; display: flex; align-items: center; gap: 10px; background: rgba(0,0,0,0.5); padding: 10px 20px;">
            <i class="fas fa-arrow-left"></i> Back to Browse
        </a>
    </div>

    <main class="auth-wrapper" style="display: flex; justify-content: center; align-items: center; min-height: 100vh;">
        <div class="auth-container" style="margin-top: 0;"> 
            <div class="auth-form">
                <h1 style="text-align: center;">Admin Portal</h1>
                <p style="text-align: center; color: #aaa; margin-bottom: 30px;">Elite Estates Management</p>
                
                <?php if($error): ?>
                    <div class="error-message" style="text-align: center; background: rgba(229, 9, 20, 0.2); padding: 10px; border-radius: 4px;">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form action="admin_login.php" method="post">
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Admin Email" required>
                    </div>
                    <div class="form-group">
                        <input type="password" name="password" placeholder="Password" required>
                    </div>
                    <button type="submit" class="btn">Login as Admin</button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>