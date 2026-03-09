<?php
// 1. Session and Config
session_start();
include 'config.php';

// 2. Security Check: Redirect if not logged in
if (!isset($_SESSION['user_id']) && !isset($_SESSION['is_admin'])) {
    header("Location: login.php");
    exit();
}

// 3. Deep Fetch Email Fallback
// If session email is missing, we fetch it manually to prevent "Session Expired" errors
$user_email = $_SESSION['user_email'] ?? ($_SESSION['email'] ?? null);

if (!$user_email && isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT email FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user_record = $stmt->fetch();
    if ($user_record) {
        $user_email = $user_record['email'];
        $_SESSION['user_email'] = $user_email; // Save it back to session for next time
    } else {
        $user_email = 'Guest';
    }
}

// 4. Fetch Property Title for the Enquiry
$property_id = $_GET['id'] ?? ($_POST['property_id'] ?? 0);
$property_title = "Unknown Property";

if ($property_id > 0) {
    $stmt = $pdo->prepare("SELECT title FROM properties WHERE id = ?");
    $stmt->execute([$property_id]);
    $prop = $stmt->fetch();
    if ($prop) {
        $property_title = $prop['title'];
    }
}

// 5. Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $p_id = $_POST['property_id'];
    $p_title = $_POST['property_title']; 
    $user_name = $_POST['name'];
    $final_email = $_POST['hidden_email']; // Using the email from the hidden field
    $message = $_POST['message'];

    if ($final_email === 'Guest' || empty($final_email)) {
        echo "<script>alert('Error: Your session is missing email data. Please log in again.'); window.location.href = 'login.php';</script>";
        exit();
    }

    try {
        $sql = "INSERT INTO enquiries (property_id, property_title, user_name, user_email, message) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$p_id, $p_title, $user_name, $final_email, $message]);

        echo "<script>
                alert('Success! Your enquiry for " . addslashes($p_title) . " has been sent.');
                window.location.href = 'browse.php';
              </script>";
        exit();

    } catch (PDOException $e) {
        echo "<script>alert('Database Error: " . addslashes($e->getMessage()) . "');</script>";
    }
}

include 'header.php';
?>

<style>
    .contact-wrapper {
        min-height: 90vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #050505;
        padding: 100px 20px;
    }
    .contact-card {
        background: #111;
        width: 100%;
        max-width: 550px;
        padding: 50px;
        border-radius: 15px;
        border: 1px solid #222;
        box-shadow: 0 25px 50px rgba(0,0,0,0.5);
    }
    .contact-card h1 { color: #fff; font-weight: 900; text-align: center; margin-bottom: 5px; }
    .prop-tag { color: #c7a17a; text-align: center; text-transform: uppercase; letter-spacing: 2px; font-size: 11px; margin-bottom: 35px; font-weight: bold; }
    
    .luxury-input-group { margin-bottom: 25px; }
    .luxury-input-group label { display: block; color: #666; font-size: 12px; margin-bottom: 8px; text-transform: uppercase; font-weight: 700; }
    .luxury-input-group input, .luxury-input-group textarea {
        width: 100%;
        background: #1a1a1a;
        border: 1px solid #333;
        padding: 15px;
        color: #fff;
        border-radius: 5px;
        transition: 0.3s;
    }
    .luxury-input-group input:focus, .luxury-input-group textarea:focus { border-color: #c7a17a; }
    
    .btn-send-enquiry {
        width: 100%;
        padding: 18px;
        background: #c7a17a;
        color: #000;
        border: none;
        font-weight: 900;
        text-transform: uppercase;
        cursor: pointer;
        transition: 0.3s;
        border-radius: 5px;
    }
    .btn-send-enquiry:hover { background: #fff; transform: translateY(-3px); }
</style>

<main class="contact-wrapper">
    <div class="contact-card">
        <h1>Elite Inquiry</h1>
        <p class="prop-tag"><?php echo htmlspecialchars($property_title); ?></p>
        
        <form action="contact_agent.php" method="POST">
            <input type="hidden" name="property_id" value="<?php echo htmlspecialchars($property_id); ?>">
            <input type="hidden" name="property_title" value="<?php echo htmlspecialchars($property_title); ?>">
            <input type="hidden" name="hidden_email" value="<?php echo htmlspecialchars($user_email); ?>">
            
            <div class="luxury-input-group">
                <label>Registered Full Name</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?>" required>
            </div>

            <div class="luxury-input-group">
                <label>Verified Email</label>
                <input type="text" value="<?php echo htmlspecialchars($user_email); ?>" disabled style="opacity: 0.4;">
            </div>
            
            <div class="luxury-input-group">
                <label>Personal Message</label>
                <textarea name="message" rows="4" required>I am interested in viewing the property "<?php echo htmlspecialchars($property_title); ?>" and would like to request more details.</textarea>
            </div>
            
            <button type="submit" class="btn-send-enquiry">Request Priority Access</button>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="property_detail.php?id=<?php echo $property_id; ?>" style="color: #444; text-decoration: none; font-size: 13px;">Cancel and go back</a>
            </div>
        </form>
    </div>
</main>

<?php include 'footer.php'; ?>