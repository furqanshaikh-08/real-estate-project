<?php
session_start();
include 'config.php';

$error = ''; $success = ''; $step = 1;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // STEP 1: Find the User
    if (isset($_POST['check_email'])) {
        $stmt = $pdo->prepare("SELECT email, security_question FROM users WHERE email = ?");
        $stmt->execute([$_POST['email']]);
        $user = $stmt->fetch();
        if ($user) {
            $_SESSION['reset_email'] = $user['email'];
            $_SESSION['reset_question'] = $user['security_question'];
            $step = 2;
        } else { $error = "No account found with that email."; }
    } 
    // STEP 2: Verify Answer
    elseif (isset($_POST['verify_answer'])) {
        $stmt = $pdo->prepare("SELECT security_answer FROM users WHERE email = ?");
        $stmt->execute([$_SESSION['reset_email']]);
        $correct_answer = $stmt->fetchColumn();

        if (strtolower(trim($_POST['answer'])) === $correct_answer) {
            $step = 3;
        } else { 
            $error = "Incorrect answer. Please try again.";
            $step = 2;
        }
    }
    // STEP 3: Update Password
    elseif (isset($_POST['reset_password'])) {
        $new_pass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
        $stmt->execute([$new_pass, $_SESSION['reset_email']]);
        
        $success = "Password updated! <a href='login.php' style='color:#c7a17a; font-weight:bold;'>Click here to Login</a>";
        unset($_SESSION['reset_email'], $_SESSION['reset_question']);
        $step = 4; // Completion state
    }
}
?>

<?php include 'header.php'; ?>
<body style="background: #0a0a0a; color: white; display: flex; justify-content: center; align-items: center; min-height: 100vh;">
    
    <div class="auth-form" style="width: 400px; border-top: 4px solid #c7a17a; box-shadow: 0 15px 35px rgba(0,0,0,0.6);">
        <h1 style="margin-bottom: 20px; font-size: 26px; font-weight: 900; letter-spacing: -1px;">Reset Password</h1>
        
        <?php if($error): ?>
            <div style="background: rgba(232, 124, 3, 0.2); border: 1px solid #e87c03; color: #e87c03; padding: 12px; margin-bottom: 15px; border-radius: 4px; font-size: 14px; text-align: center;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if($success): ?>
            <div style="background: rgba(46, 204, 113, 0.2); border: 1px solid #2ecc71; color: #2ecc71; padding: 12px; margin-bottom: 15px; border-radius: 4px; font-size: 14px; text-align: center;">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <?php if($step == 1): ?>
            <form method="POST">
                <p style="color:#888; margin-bottom:15px; font-size: 14px;">Enter your email to find your security question.</p>
                <div class="form-group">
                    <input type="email" name="email" placeholder="Email Address" required>
                </div>
                <button name="check_email" type="submit" class="btn">Continue</button>
            </form>

        <?php elseif($step == 2): ?>
            <form method="POST">
                <p style="color:#aaa; margin-bottom:10px; font-size: 14px;">Security Question:</p>
                <p style="background: rgba(199, 161, 122, 0.1); padding: 15px; border-radius: 4px; color:#c7a17a; margin-bottom: 20px; font-weight: bold; border-left: 3px solid #c7a17a;">
                    <?php echo $_SESSION['reset_question']; ?>
                </p>
                <div class="form-group">
                    <input type="text" name="answer" placeholder="Your Answer" required>
                </div>
                <button name="verify_answer" type="submit" class="btn">Verify Answer</button>
            </form>

        <?php elseif($step == 3): ?>
            <form method="POST">
                <p style="color:#aaa; margin-bottom:15px; font-size: 14px;">Identity verified! Set your new password.</p>
                <div class="form-group">
                    <input type="password" name="new_password" placeholder="New Password" required>
                </div>
                <button name="reset_password" type="submit" class="btn">Reset Password</button>
            </form>
        <?php endif; ?>
        
        <div style="margin-top:25px; text-align:center;">
            <a href="login.php" style="color:#737373; text-decoration:none; font-size:14px; transition: 0.3s;" onmouseover="this.style.color='#c7a17a'" onmouseout="this.style.color='#737373'">Back to Login</a>
        </div>
    </div>

</body>