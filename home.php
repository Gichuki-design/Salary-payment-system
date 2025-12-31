
<?php
ob_start();
session_start();
$user_id = $_SESSION['id'];
$e = mysqli_connect("localhost", "root", "", "salary");
$f = "SELECT 
        reg.id, 
        reg.Name, 
        reg.Phone, 
        reg.Email, 
        reg.Department, 
        reg.Position, 
        updates.Expenses, 
        updates.Deductions, 
        updates.Net, 
        updates.Approvals, 
        updates.Comments
      FROM reg
      LEFT JOIN updates ON reg.id = updates.employee_id
      WHERE reg.id = '$user_id'";
$g=mysqli_query($e,$f);
$h=mysqli_fetch_array($g);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard - Murang'a Payment System</title>
    <link rel="stylesheet" href="style7.css">
    <link rel="stylesheet" href="style3.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar (unchanged) -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <div class="logo-icon">
                        <i class="fas fa-money-check-alt"></i>
                    </div>
                    <div class="logo-text">Murang'a Payments</div>
                </div>
                <button class="toggle-btn" id="toggleSidebar">
                    <i class="fas fa-chevron-left"></i>
                </button>
            </div>
            
            <div class="sidebar-menu">
                <a href="home.php" class="menu-item active">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
                <a href="profile.php" class="menu-item">
                    <i class="fas fa-user-circle"></i>
                    <span>My Profile</span>
                </a>
                <a href="salaryinfo.php" class="menu-item">
                    <i class="fas fa-money-bill-wave"></i>
                    <span>Salary Information</span>
                    <span class="badge">New</span>
                </a>
                <a href="payslip.php" class="menu-item">
                    <i class="fas fa-file-invoice-dollar"></i>
                    <span>Payslips</span>
                </a>
                <a href="financial.php" class="menu-item">
                    <i class="fas fa-chart-line"></i>
                    <span>Financial Reports</span>
                </a>
                 <a href="message.php" class="menu-item active">
                    <i class="fas fa-envelope"></i>
                    <span>Messages</span>
                <a href="setting.php" class="menu-item">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
                <a href="message.php" class="menu-item">
                    <i class="fas fa-question-circle"></i>
                    <span>Help & Support</span>
                </a>
                <a href="logout.php" class="menu-item">
                    <i class="fas fa-arrow-right-from-bracket"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Header (unchanged) -->
            <div class="top-header">
                <div class="page-title">
                    <h1>Employee Dashboard</h1>
                </div>
                
                <div class="user-menu">
                    <div class="notification-icon">
                        <a href="message.php"> <i class="fas fa-bell"></i></a>
                         <a href="message.php"> <span class="notification-badge">3</span></i></a>
                    </div>
                    
                    <div class="user-profile">
                        <div class="avatar"><?php
                         $name = $h['Name'];
                         $words = explode(' ', trim($name));
                         $initials = '';

                         foreach ($words as $w) {
                         $initials .= strtoupper($w[0]);
}

echo $initials;
?></div>
                        <div class="user-info">
                            <div class="user-name"><?= $h['Name']; ?></div>
                            <div class="user-role"> Department</div>
                        </div>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
            </div>
            
            <!-- Dashboard Content -->
            <div class="dashboard-content">
                <!-- Welcome Banner (unchanged) -->
                <div class="welcome-banner">
                    <div class="welcome-text">
                        <h2>Welcome back, <?= $h['Name']; ?> 👋</h2>
                        <p>Here's your financial overview for November 2023. Your next salary payment is scheduled for 28th November.</p>
                    </div>
                    
                    <div class="welcome-stats">
                        <div class="stat-item">
                            <div class="stat-icon">
                                <i class="fas fa-wallet"></i>
                            </div>
                            <div class="stat-info">
                                <p>Net Salary</p>
                                <h6>check on portal</h6>
                            </div>
                        </div>
                        
                        <div class="stat-item">
                            <div class="stat-icon">
                                <i class="fas fa-piggy-bank"></i>
                            </div>
                            <div class="stat-info">
                                <h3>KSh 12,500</h3>
                                <p>Monthly Savings</p>
                            </div>
                        </div>
                        
                        <div class="stat-item">
                            <div class="stat-icon">
                                <i class="fas fa-chart-bar"></i>
                            </div>
                            <div class="stat-info">
                                <h3>98%</h3>
                                <p>Payment Accuracy</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Enhanced Cards Grid -->
                <div class="cards-grid">
                    <!-- Financial News Card -->
                    <div class="card news-card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-newspaper text-primary"></i>
                                Financial News & Updates
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="finance-updates">
                                <div class="news-item">
                                    <div class="news-title">Central Bank maintains base rate at 10.5%</div>
                                    <div class="news-date">November 15, 2023</div>
                                </div>
                                <div class="news-item">
                                    <div class="news-title">New tax guidelines for 2024 announced</div>
                                    <div class="news-date">November 12, 2023</div>
                                </div>
                                <div class="news-item">
                                    <div class="news-title">KES strengthens against USD in weekly trading</div>
                                    <div class="news-date">November 10, 2023</div>
                                </div>
                                <div class="news-item">
                                    <div class="news-title">Retirement benefits authority updates contribution rates</div>
                                    <div class="news-date">November 8, 2023</div>
                                </div>
                                <div class="news-item">
                                    <div class="news-title">Inflation rate drops to 6.3% in October</div>
                                    <div class="news-date">November 5, 2023</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Market Overview Card -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-chart-line text-success"></i>
                                Market Overview
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="stats-grid">
                                <div class="stat-box">
                                    <div class="stat-value trend-up">+2.3%</div>
                                    <div class="stat-label">NSE Index</div>
                                </div>
                                <div class="stat-box">
                                    <div class="stat-value">152.4</div>
                                    <div class="stat-label">KES/USD</div>
                                </div>
                                <div class="stat-box">
                                    <div class="stat-value trend-down">-0.8%</div>
                                    <div class="stat-label">Inflation</div>
                                </div>
                                <div class="stat-box">
                                    <div class="stat-value">10.5%</div>
                                    <div class="stat-label">Base Rate</div>
                                </div>
                            </div>
                            <div class="market-indicators">
                                <div class="indicator">
                                    <div class="indicator-value trend-up">+1.2%</div>
                                    <div class="stat-label">Bonds</div>
                                </div>
                                <div class="indicator">
                                    <div class="indicator-value trend-up">+0.7%</div>
                                    <div class="stat-label">T-Bills</div>
                                </div>
                                <div class="indicator">
                                    <div class="indicator-value trend-down">-0.3%</div>
                                    <div class="stat-label">Forex</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Recent Updates Card -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-bell text-warning"></i>
                                Recent Updates
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="finance-updates">
                                <div class="update-item">
                                    <div class="update-icon bg-success text-white">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div class="update-content">
                                        <div class="update-title">Salary processed for October</div>
                                        <div class="update-time">2 days ago</div>
                                    </div>
                                </div>
                                <div class="update-item">
                                    <div class="update-icon bg-info text-white">
                                        <i class="fas fa-info-circle"></i>
                                    </div>
                                    <div class="update-content">
                                        <div class="update-title">New payslip format available</div>
                                        <div class="update-time">5 days ago</div>
                                    </div>
                                </div>
                                <div class="update-item">
                                    <div class="update-icon bg-primary text-white">
                                        <i class="fas fa-file-alt"></i>
                                    </div>
                                    <div class="update-content">
                                        <div class="update-title">Tax documents ready for download</div>
                                        <div class="update-time">1 week ago</div>
                                    </div>
                                </div>
                                <div class="update-item">
                                    <div class="update-icon bg-warning text-white">
                                        <i class="fas fa-exclamation-triangle"></i>
                                    </div>
                                    <div class="update-content">
                                        <div class="update-title">Medical scheme renewal reminder</div>
                                        <div class="update-time">2 weeks ago</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Resources Card -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-link text-info"></i>
                                Quick Resources
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="quick-links">
                                <a href="#" class="quick-link">
                                    <i class="fas fa-file-pdf text-danger"></i>
                                    <span>Tax Forms</span>
                                </a>
                                <a href="#" class="quick-link">
                                    <i class="fas fa-calendar-alt text-primary"></i>
                                    <span>Payment Schedule</span>
                                </a>
                                <a href="#" class="quick-link">
                                    <i class="fas fa-calculator text-success"></i>
                                    <span>Salary Calculator</span>
                                </a>
                                <a href="#" class="quick-link">
                                    <i class="fas fa-book text-warning"></i>
                                    <span>Policy Handbook</span>
                                </a>
                                <a href="#" class="quick-link">
                                    <i class="fas fa-headset text-info"></i>
                                    <span>HR Support</span>
                                </a>
                                <a href="#" class="quick-link">
                                    <i class="fas fa-download text-secondary"></i>
                                    <span>Documents</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Savings Goals Card -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-bullseye text-danger"></i>
                                Savings Goals
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="progress mb-3">
                                <div class="progress-bar bg-success" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <p><strong>Emergency Fund:</strong> KSh 75,000 / KSh 100,000</p>
                            
                            <div class="progress mb-3">
                                <div class="progress-bar bg-info" role="progressbar" style="width: 40%" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <p><strong>Vacation Fund:</strong> KSh 20,000 / KSh 50,000</p>
                            
                            <div class="progress mb-3">
                                <div class="progress-bar bg-warning" role="progressbar" style="width: 60%" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <p><strong>Investment Fund:</strong> KSh 90,000 / KSh 150,000</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

   <script src="script3.js"></script>
</body>
</html>