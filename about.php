<?php 
// 1. You must start the session to see if the user is logged in
session_start(); 
include 'config.php'; 
?>

<?php include 'header.php'; ?>

<main class="browse-container" style="color: white; line-height: 1.6;">
    <div style="max-width: 800px; margin: 0 auto; text-align: center; padding: 50px 20px;">
        <h1 style="font-size: 3rem; margin-bottom: 20px; font-family: 'Arial Black';">Building Your Future</h1>
        <p style="font-size: 1.2rem; color: #aaa;">We are the leading platform for finding luxury homes, commercial spaces, and rental apartments. Our mission is to simplify the home-buying process.</p>
        
        <div style="display: flex; gap: 30px; margin-top: 50px;">
            <div style="flex: 1; background: #222; padding: 30px; border-radius: 8px; border-bottom: 3px solid #e50914;">
                <h3 style="color: #e50914;">10k+ Properties</h3>
                <p>Wide range of listings updated daily across the globe.</p>
            </div>
            <div style="flex: 1; background: #222; padding: 30px; border-radius: 8px; border-bottom: 3px solid #e50914;">
                <h3 style="color: #e50914;">Verified Agents</h3>
                <p>Work with the most trusted names in the industry.</p>
            </div>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>