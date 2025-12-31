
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
$h=mysqli_fetch_assoc($g);

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard - Murang'a Payment System</title>
    <link rel="stylesheet" href="style3.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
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
                <a href="#" class="menu-item">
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
            <!-- Top Header -->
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
                            <div class="user-role"><?= $h['Department']; ?> Department</div>
                        </div>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
            </div>
            
            <!-- Dashboard Content -->
            <div class="dashboard-content">
                <!-- Welcome Banner -->
                <div class="welcome-banner">
                    <div class="welcome-text">
                        <h2>Welcome back, <?= $h['Name']; ?>! 👋</h2>
                        <p>Here's your financial overview for November 2023. Your next salary payment is scheduled for 28th November.</p>
                    </div>
                    
                    <div class="welcome-stats">
                        <div class="stat-item">
                            <div class="stat-icon">
                                <i class="fas fa-wallet"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?= (!empty($h['Net']) && $h['Net'] != 0) ? $h['Net'] : 'Not Paid'; ?>
</h3>
                                <p>Net Salary</p>
                            </div>
                        </div>
                        
                        <div class="stat-item">
                            <div class="stat-icon">
                                <i class="fas fa-piggy-bank"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?= (!empty($h['Expenses']) && $h['Expenses'] != 0) ? $h['Expenses'] : 'Not yet calculated'; ?></h3>
                                <p>Monthly Expenses</p>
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
                
                <!-- Cards Grid -->
                <div class="cards-grid">
                    <!-- Salary Card -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-money-bill-wave text-success"></i>
                                Salary Overview
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="salary-amount">KSh <?= (!empty($h['Net']) && $h['Net'] != 0) ? $h['Net'] : 'Not Paid'; ?>
</div>
                            <p class="text-muted">Net pay for this month</p>
                            
                            <ul class="salary-details">
                                <li>
                                    <span>Expenses:</span>
                                    <span><?= (!empty($h['Expenses']) && $h['Expenses'] != 0) ? $h['Expenses'] : 'Not yet calculated'; ?>
</span>
                                </li>
                                <li>
                                    <span>Allowances:</span>
                                    <span>KSh 8,500</span>
                                </li>
                                <li>
                                    <span>Deductions:</span>
                                    <span class="text-danger">-KSh <?= (!empty($h['Deductions']) && $h['Deductions'] != 0) ? $h['Deductions'] : 'Not calculated '; ?>
</span>
                                </li>
                                <li class="fw-bold">
                                    <span>Net Salary:</span>
                                    <span class="text-success">KSh <?= (!empty($h['Net']) && $h['Net'] != 0) ? $h['Net'] : 'Not Paid'; ?>
                                               </span>
                                </li>
                            </ul>
                            
                            <button class="btn btn-primary w-100 mt-3">
                                <i class="fas fa-download me-2"></i>Download Payslip
                            </button>
                        </div>
                    </div>
                    
                    <!-- Quick Actions Card -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-bolt text-warning"></i>
                                Quick Actions
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="quick-actions">
                                <a href="#" class="action-btn">
                                    <i class="fas fa-user-edit"></i>
                                    <span>Update Profile</span>
                                </a>
                                <a href="#" class="action-btn">
                                    <i class="fas fa-file-pdf"></i>
                                    <span>Tax Documents</span>
                                </a>
                                <a href="#" class="action-btn">
                                    <i class="fas fa-history"></i>
                                    <span>Payment History</span>
                                </a>
                                <a href="#" class="action-btn">
                                    <i class="fas fa-question"></i>
                                    <span>Get Help</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Recent Activity Card -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-history text-info"></i>
                                Recent Activity
                            </h3>
                        </div>
                        <div class="card-body">
                            <ul class="activity-list">
                                <li class="activity-item">
                                    <div class="activity-icon success">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div class="activity-content">
                                        <p>October salary processed</p>
                                        <div class="activity-time">2 days ago</div>
                                    </div>
                                </li>
                                <li class="activity-item">
                                    <div class="activity-icon info">
                                        <i class="fas fa-info"></i>
                                    </div>
                                    <div class="activity-content">
                                        <p>Profile information updated</p>
                                        <div class="activity-time">1 week ago</div>
                                    </div>
                                </li>
                                <li class="activity-item">
                                    <div class="activity-icon warning">
                                        <i class="fas fa-exclamation"></i>
                                    </div>
                                    <div class="activity-content">
                                        <p>Tax document submission reminder</p>
                                        <div class="activity-time">2 weeks ago</div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Financial Overview Card -->
                    
                </div>
            </div>
        </div>
    </div>

   <script src="script3.js"></script>
</body>
</html>