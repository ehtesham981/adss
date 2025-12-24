<?php
require_once 'includes/config.php';
include 'header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>Earn Money Online with Ads Predia</h1>
        <p>Complete micro tasks, monetize your website, or advertise your products. Join thousands of users earning daily with our platform.</p>
        <div style="display: flex; gap: 15px; justify-content: center; margin-top: 30px;">
            <?php if(!isset($_SESSION['user_id'])): ?>
                <a href="register.php" class="btn">
                    <i class="fas fa-user-plus"></i> Get Started Free
                </a>
                <a href="login.php" class="btn btn-outline">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </a>
            <?php else: ?>
                <a href="dashboard.php" class="btn">
                    <i class="fas fa-tachometer-alt"></i> Go to Dashboard
                </a>
                <a href="pages/tasks.php" class="btn btn-outline">
                    <i class="fas fa-tasks"></i> Start Earning
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features">
    <div class="container">
        <h2 class="section-title">Why Choose Ads Predia?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
                <h3>Earn Money Daily</h3>
                <p>Complete simple tasks and get paid instantly. Withdraw your earnings anytime.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-globe"></i>
                </div>
                <h3>Monetize Websites</h3>
                <p>Add your website to our network and earn from CPC/CPM ads. High paying rates.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <h3>Advertise Smartly</h3>
                <p>Reach targeted audience with our advertising platform. CPA, CPC, CPM models available.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3>Referral Program</h3>
                <p>Earn 20% from your referrals' earnings. Unlimited referral levels.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Secure Payments</h3>
                <p>SSL secured payments. Multiple withdrawal methods including PayPal, Payeer, and Bank.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>24/7 Support</h3>
                <p>Our support team is always ready to help you with any questions or issues.</p>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section style="background: linear-gradient(135deg, var(--primary), var(--secondary)); color: white; padding: 80px 0;">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; text-align: center;">
            <div>
                <h3 style="font-size: 48px; margin-bottom: 10px;">5,000+</h3>
                <p>Active Users</p>
            </div>
            <div>
                <h3 style="font-size: 48px; margin-bottom: 10px;">$50,000+</h3>
                <p>Paid to Users</p>
            </div>
            <div>
                <h3 style="font-size: 48px; margin-bottom: 10px;">100,000+</h3>
                <p>Tasks Completed</p>
            </div>
            <div>
                <h3 style="font-size: 48px; margin-bottom: 10px;">2,000+</h3>
                <p>Websites Monetized</p>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>