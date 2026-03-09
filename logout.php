<?php
// Start the session to gain access to session variables
session_start();

// Unset all session variables (user_id, user_name, etc.)
$_SESSION = array();

// If you want to kill the session cookie as well (highly recommended for security)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Finally, destroy the session on the server
session_destroy();

// Redirect the user to the homepage
header("Location: index.php");
exit();
?>