<?php
session_start();
include 'config.php';

if(isset($_SESSION['user_id'])) {
    header("Location: browse.php");
    exit();
}

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        header("Location: browse.php");
        exit();
    } else {
        $error = "Invalid email or password";
    }
}
?>

<?php include 'header.php'; ?>

<body style="background-image:linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1350&q=80'); background-size: cover; background-position: center; background-attachment: fixed;">

<main class="auth-wrapper">
    <div class="auth-container">
        <div class="auth-form" style="border-top: 4px solid #c7a17a; box-shadow: 0 15px 35px rgba(0,0,0,0.5);">
            <h1 style="color: white; margin-bottom: 25px; font-weight: 900; letter-spacing: -1px;">Sign In</h1>
            
            <?php if(isset($_GET['signup']) && $_GET['signup'] == 'success'): ?>
                <div style="background: rgba(46, 204, 113, 0.2); border: 1px solid #2ecc71; padding: 10px; border-radius: 4px; margin-bottom: 15px; color: #2ecc71; text-align: center; font-size: 14px;">
                    Account created! Please sign in below.
                </div>
            <?php endif; ?>

            <?php if($error): ?>
                <div style="background: rgba(232, 124, 3, 0.2); border: 1px solid #e87c03; padding: 10px; border-radius: 4px; margin-bottom: 15px; color: #e87c03; text-align: center; font-size: 14px;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="post">
                <div class="form-group">
                    <input type="email" name="email" placeholder="Email" required>
                </div>
                <div class="form-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <button type="submit" class="btn">Sign In</button>
            </form>

            <div class="auth-links" style="margin-top: 25px; color: #737373; font-size: 14px;">
                <div style="margin-bottom: 8px;">
                    <a href="forgot_password.php" style="color: #aaa; text-decoration: none; transition: 0.3s;">Forgot password?</a>
                </div>
                <div>
                    New to the platform? <a href="signup.php" style="color: #c7a17a; text-decoration: none; font-weight: bold;">Sign up now.</a>
                </div>
            </div>
        </div>
    </div>
</main>

</body>