<?php
require_once 'includes/config.php';

if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

include 'header.php';
?>

<div class="dashboard">
    <div class="container">
        <h1 style="margin-bottom: 30px;">Dashboard Overview</h1>
        
        <div class="dashboard-grid">
            <div class="dashboard-card">
                <h3>Total Balance</h3>
                <div class="amount">$0.00</div>
                <p style="color: var(--gray); font-size: 14px;">Available Funds</p>
            </div>
            
            <div class="dashboard-card">
                <h3>Today's Earnings</h3>
                <div class="amount" style="color: var(--success);">$0.00</div>
                <p style="color: var(--gray); font-size: 14px;">From tasks & referrals</p>
            </div>
            
            <div class="dashboard-card">
                <h3>Total Tasks</h3>
                <div class="amount">0</div>
                <p style="color: var(--gray); font-size: 14px;">Completed this month</p>
            </div>
            
            <div class="dashboard-card">
                <h3>Referral Earnings</h3>
                <div class="amount" style="color: var(--secondary);">$0.00</div>
                <p style="color: var(--gray); font-size: 14px;">From 0 referrals</p>
            </div>
        </div>
        
        <div class="stats-grid" style="margin-top: 40px;">
            <div class="stat-card">
                <h3><i class="fas fa-chart-line"></i> Recent Activities</h3>
                <ul style="list-style: none; padding: 0;">
                    <li style="padding: 10px 0; border-bottom: 1px solid var(--gray-light);">
                        <span>No activities yet</span>
                    </li>
                </ul>
            </div>
            
            <div class="stat-card">
                <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; margin-top: 20px;">
                    <a href="pages/tasks.php" class="btn" style="padding: 10px;">
                        <i class="fas fa-tasks"></i> Browse Tasks
                    </a>
                    <a href="pages/wallet.php?addfunds" class="btn" style="padding: 10px;">
                        <i class="fas fa-plus"></i> Add Funds
                    </a>
                    <a href="pages/monetization.php" class="btn" style="padding: 10px;">
                        <i class="fas fa-globe"></i> Add Website
                    </a>
                    <a href="pages/campaigns.php?create" class="btn" style="padding: 10px;">
                        <i class="fas fa-bullhorn"></i> Create Campaign
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Tasks Section -->
        <div style="margin-top: 50px;">
            <h2 style="margin-bottom: 20px;">Available Tasks</h2>
            <div class="table">
                <table style="width: 100%;">
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Reward</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Like Facebook Page</td>
                            <td>$0.10</td>
                            <td><button class="btn" style="padding: 5px 15px;">Start</button></td>
                        </tr>
                        <tr>
                            <td>Watch Video</td>
                            <td>$0.05</td>
                            <td><button class="btn" style="padding: 5px 15px;">Start</button></td>
                        </tr>
                        <tr>
                            <td>Website Visit (60 seconds)</td>
                            <td>$0.08</td>
                            <td><button class="btn" style="padding: 5px 15px;">Start</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>