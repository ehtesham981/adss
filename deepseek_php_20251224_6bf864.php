<?php
// header.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ads Predia - Micro Task & Monetization Platform</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
</head>
<body>
    <!-- Top Notification Bar -->
    <div class="top-bar">
        <div class="container">
            <span>🎉 Welcome to Ads Predia - Earn Money Online!</span>
            <span class="top-bar-right">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <span><i class="fas fa-user"></i> <?php echo $_SESSION['username']; ?></span>
                <?php else: ?>
                    <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                    <a href="register.php"><i class="fas fa-user-plus"></i> Register</a>
                <?php endif; ?>
            </span>
        </div>
    </div>

    <!-- Main Navigation -->
    <nav class="navbar">
        <div class="container">
            <!-- Logo -->
            <a href="index.php" class="logo">
                <i class="fas fa-ad"></i>
                <span>Ads <span class="logo-highlight">Predia</span></span>
            </a>

            <!-- Mobile Menu Toggle -->
            <button class="menu-toggle" id="mobile-menu">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Navigation Links -->
            <div class="nav-links" id="nav-links">
                <?php if(!isset($_SESSION['user_id'])): ?>
                    <!-- Before Login Navbar -->
                    <a href="index.php" class="nav-link"><i class="fas fa-home"></i> Home</a>
                    <a href="#" class="nav-link"><i class="fas fa-info-circle"></i> About</a>
                    
                    <!-- MicroTask Dropdown -->
                    <div class="dropdown">
                        <a href="#" class="nav-link dropdown-toggle">
                            <i class="fas fa-tasks"></i> MicroTask <i class="fas fa-chevron-down"></i>
                        </a>
                        <div class="dropdown-menu">
                            <a href="#"><i class="fas fa-thumbs-up"></i> Like Posts</a>
                            <a href="#"><i class="fas fa-youtube"></i> Subscribe Channels</a>
                            <a href="#"><i class="fab fa-facebook"></i> Follow Pages</a>
                            <a href="#"><i class="fas fa-globe"></i> Visit Sites</a>
                        </div>
                    </div>
                    
                    <!-- Publishers Dropdown -->
                    <div class="dropdown">
                        <a href="#" class="nav-link dropdown-toggle">
                            <i class="fas fa-users"></i> Publishers <i class="fas fa-chevron-down"></i>
                        </a>
                        <div class="dropdown-menu">
                            <a href="#"><i class="fas fa-plus"></i> Add Website</a>
                            <a href="#"><i class="fas fa-ad"></i> Ad Zone</a>
                            <a href="#"><i class="fas fa-chart-line"></i> Revenues</a>
                            <a href="#"><i class="fas fa-chart-bar"></i> Analytics</a>
                        </div>
                    </div>
                    
                    <!-- Advertisers Dropdown -->
                    <div class="dropdown">
                        <a href="#" class="nav-link dropdown-toggle">
                            <i class="fas fa-bullhorn"></i> Advertisers <i class="fas fa-chevron-down"></i>
                        </a>
                        <div class="dropdown-menu">
                            <a href="#"><i class="fas fa-campaign"></i> Campaigns</a>
                            <a href="#"><i class="fas fa-traffic"></i> Traffic</a>
                            <a href="#"><i class="fas fa-handshake"></i> CPA</a>
                            <a href="#"><i class="fas fa-mouse-pointer"></i> CPC</a>
                            <a href="#"><i class="fas fa-eye"></i> CPM</a>
                            <a href="#"><i class="fas fa-chart-pie"></i> Analytics</a>
                        </div>
                    </div>
                    
                    <a href="#" class="nav-link"><i class="fas fa-envelope"></i> Contact Us</a>
                    
                <?php else: ?>
                    <!-- After Login Navbar -->
                    <a href="dashboard.php" class="nav-link"><i class="fas fa-home"></i> Home</a>
                    
                    <!-- Tasks Dropdown -->
                    <div class="dropdown">
                        <a href="#" class="nav-link dropdown-toggle">
                            <i class="fas fa-tasks"></i> Tasks <i class="fas fa-chevron-down"></i>
                        </a>
                        <div class="dropdown-menu">
                            <a href="pages/tasks.php"><i class="fas fa-list"></i> All Tasks</a>
                            <a href="pages/tasks.php?create"><i class="fas fa-plus-circle"></i> Create Task</a>
                        </div>
                    </div>
                    
                    <!-- Monetization Dropdown -->
                    <div class="dropdown">
                        <a href="#" class="nav-link dropdown-toggle">
                            <i class="fas fa-money-bill-wave"></i> Monetization <i class="fas fa-chevron-down"></i>
                        </a>
                        <div class="dropdown-menu">
                            <a href="pages/monetization.php"><i class="fas fa-plus"></i> Add Website</a>
                            <a href="pages/monetization.php?type=cpc"><i class="fas fa-mouse-pointer"></i> CPC System</a>
                            <a href="pages/monetization.php?type=cpm"><i class="fas fa-eye"></i> CPM System</a>
                            <a href="pages/monetization.php?analytics"><i class="fas fa-chart-bar"></i> Analytics</a>
                        </div>
                    </div>
                    
                    <!-- Advertise Dropdown -->
                    <div class="dropdown">
                        <a href="#" class="nav-link dropdown-toggle">
                            <i class="fas fa-bullhorn"></i> Advertise <i class="fas fa-chevron-down"></i>
                        </a>
                        <div class="dropdown-menu">
                            <a href="pages/campaigns.php"><i class="fas fa-campaign"></i> Campaigns</a>
                            <a href="pages/campaigns.php?create"><i class="fas fa-plus-circle"></i> Create Campaign</a>
                            <a href="pages/advertise.php"><i class="fas fa-chart-line"></i> Traffic Charts</a>
                            <a href="pages/wallet.php?addfunds"><i class="fas fa-plus-circle"></i> Add Funds</a>
                        </div>
                    </div>
                    
                    <!-- Wallet -->
                    <a href="pages/wallet.php" class="nav-link"><i class="fas fa-wallet"></i> Wallet</a>
                    
                    <!-- User Profile Dropdown -->
                    <div class="dropdown user-dropdown">
                        <a href="#" class="nav-link user-avatar">
                            <img src="assets/images/avatar-placeholder.jpg" alt="User Avatar">
                            <span><?php echo $_SESSION['username']; ?></span>
                            <i class="fas fa-chevron-down"></i>
                        </a>
                        <div class="dropdown-menu">
                            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                            <a href="profile.php"><i class="fas fa-user"></i> Profile</a>
                            <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
                            <div class="dropdown-divider"></div>
                            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>