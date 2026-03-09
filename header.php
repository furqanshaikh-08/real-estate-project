<header class="header">
    <link rel="stylesheet" href="style.css"> 
    
    <nav class="navbar">
        <div class="logo">
            <a href="index.php">
                <h2 style="color: #e50914; font-family: 'Arial Black';">ELITE<span style="color: white;">ESTATES</span></h2>
            </a>
        </div>

        <?php if(isset($_SESSION['user_id']) && !isset($_SESSION['is_admin'])): ?>
            <div class="search-container">
                <form action="search.php" method="GET">
                    <input type="text" name="query" placeholder="Search by location or type...">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>
        <?php endif; ?>

        <div class="nav-links">
            <?php 
                $current_page = basename($_SERVER['PHP_SELF']); 
                
                // Logic to get wishlist count if user is logged in
                $wishlist_count = 0;
                if(isset($_SESSION['user_id']) && !isset($_SESSION['is_admin'])) {
                    $stmt_count = $pdo->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = ?");
                    $stmt_count->execute([$_SESSION['user_id']]);
                    $wishlist_count = $stmt_count->fetchColumn();
                }
            ?>

            <?php if(isset($_SESSION['is_admin'])): ?>
                <a href="admin.php" class="nav-link" style="color: #2ecc71;">Admin Dashboard</a>
                <a href="admin_enquiries.php" class="nav-link">Enquiries</a>
                <a href="logout.php" class="nav-link">Sign Out</a>
            
            <?php elseif(isset($_SESSION['user_id'])): ?>
                <a href="saved_list.php" class="nav-link" style="color: #c7a17a;">
                    <i class="fas fa-heart"></i> Saved 
                    <span style="background: #e50914; color: white; padding: 2px 6px; border-radius: 50%; font-size: 10px; vertical-align: top;">
                        <?php echo $wishlist_count; ?>
                    </span>
                </a>

                <a href="admin_login.php" class="nav-link">Admin</a>
                
                <?php if($current_page == 'about.php'): ?>
                    <a href="browse.php" class="nav-link">Browse</a>
                <?php else: ?>
                    <a href="about.php" class="nav-link">About</a>
                <?php endif; ?>            
                <a href="logout.php" class="nav-link btn-signin">Sign Out</a>
            
            <?php else: ?>
                <a href="admin_login.php" class="nav-link">Admin</a>
                <a href="login.php" class="nav-link">Sign In</a>
                <a href="signup.php" class="nav-link btn-signin">Join Now</a>
            <?php endif; ?>
        </div>
    </nav>
</header>