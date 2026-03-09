<?php 
session_start();
include 'config.php';
include 'header.php'; 
?>

<main class="hero" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1350&q=80'); background-size: cover; background-position: center;">
    <div class="hero-content" style="text-align: center; padding: 120px 20px;">
        <h1 style="font-size: 3.5rem; margin-bottom: 20px;">Find Your Dream Home</h1>
        <p style="font-size: 1.2rem; color: #ccc; margin-bottom: 40px; max-width: 800px; margin-left: auto; margin-right: auto;">
            Experience luxury like never before. Browse thousands of hand-picked properties in the most prestigious locations.
        </p>
        
        <div class="cta-container" style="max-width: 400px; margin: 0 auto;">
            <a href="signup.php" class="btn" style="display: block; text-decoration: none; padding: 18px; font-size: 1.1rem; text-transform: uppercase; letter-spacing: 1px;">
                Get Started <i class="fas fa-chevron-right" style="margin-left: 10px;"></i>
            </a>
            <p style="margin-top: 15px; font-size: 0.9rem; color: #888;">Join our community of elite homeowners today.</p>
        </div>
    </div>
</main>

<section class="features" style="padding: 80px 50px; background: #141414;">
    
    <div class="feature-row" style="display: flex; align-items: center; gap: 50px; margin-bottom: 80px;">
        <div class="feature-text" style="flex: 1;">
            <h2 style="color: #e50914; font-size: 2.5rem; margin-bottom: 15px;">Buy & Rent</h2>
            <p style="color: #aaa; line-height: 1.8; font-size: 1.1rem;">Explore luxury apartments and affordable homes from the comfort of your couch. Our catalog is updated daily with elite listings.</p>
            <a href="browse.php" style="color: #c7a17a; text-decoration: none; margin-top: 20px; display: inline-block; font-weight: bold;">
                EXPLORE LISTINGS <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        <div class="feature-image" style="flex: 1;">
            <img src="images/index1.jpg" alt="House" style="width: 100%; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
        </div>
    </div>

    <div class="feature-row" style="display: flex; flex-direction: row-reverse; align-items: center; gap: 50px;">
        <div class="feature-text" style="flex: 1;">
            <h2 style="color: #e50914; font-size: 2.5rem; margin-bottom: 15px;">Expert Agents</h2>
            <p style="color: #aaa; line-height: 1.8; font-size: 1.1rem;">Get professional help to find the perfect deal. Our agents are available 24/7 to guide you through the paperwork and legalities.</p>
        </div>
        <div class="feature-image" style="flex: 1;">
            <img src="images/index2.jpg" alt="Agent" style="width: 100%; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>