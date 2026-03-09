<?php
session_start();
include 'config.php';

// Redirect if already logged in
if(isset($_SESSION['user_id'])) {
    header("Location: browse.php");
    exit();
}

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $s_question = $_POST['security_question'];
    $s_answer = strtolower(trim($_POST['security_answer']));
    
    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    
    if($stmt->rowCount() > 0) {
        $error = "Email already in use";
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, security_question, security_answer) VALUES (?, ?, ?, ?, ?)");
        if($stmt->execute([$name, $email, $password, $s_question, $s_answer])) {
            header("Location: login.php?signup=success");
            exit();
        } else {
            $error = "Registration failed. Please try again.";
        }
    }
}
?>

<?php include 'header.php'; ?>

<body style="background-image:linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=1350&q=80'); background-size: cover; background-position: center; background-attachment: fixed;">

<main class="auth-container" style="display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px;">
    <div class="auth-form" style="border-top: 4px solid #c7a17a; box-shadow: 0 20px 40px rgba(0,0,0,0.6);">
        <h1 style="margin-bottom: 28px; color: white; font-weight: 900; letter-spacing: -1px;">Sign Up</h1>
        
        <?php if($error): ?>
            <div style="background: rgba(232, 124, 3, 0.2); border: 1px solid #e87c03; padding: 10px; border-radius: 4px; margin-bottom: 15px; color: #e87c03; text-align: center; font-size: 14px;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="signup.php" method="post">
            <div class="form-group">
                <input type="text" name="name" placeholder="Full Name" required>
            </div>
            <div class="form-group">
                <input type="email" name="email" placeholder="Email Address" required>
            </div>
            <div class="form-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <div class="form-group" style="margin-top: 20px;">
                <label style="color: #c7a17a; font-size: 12px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 8px;">Security Question (for recovery)</label>
                <select name="security_question" required>
                    <option value="" disabled selected>Choose a question...</option>
                    <option value="What was your first pet's name?">What was your first pet's name?</option>
                    <option value="What city were you born in?">What city were you born in?</option>
                    <option value="What was your childhood nickname?">What was your childhood nickname?</option>
                </select>
            </div>
            <div class="form-group">
                <input type="text" name="security_answer" placeholder="Your Answer" required>
            </div>

            <button type="submit" class="btn">Create Account</button>
        </form>

        <div class="auth-links" style="margin-top: 20px; color: #737373; font-size: 14px;">
            Already have an account? <a href="login.php" style="color: #c7a17a; text-decoration: none; font-weight: bold;">Sign In now.</a>
        </div>
    </div>
</main>

</body>