<?php
session_start();
include 'config.php';
if(isset($_SESSION['is_admin']) && isset($_GET['id'])) {
    $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$_GET['id']]);
}
header("Location: admin.php");