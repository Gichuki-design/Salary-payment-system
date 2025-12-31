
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
    <title>Message - Murang'a Payment System</title>
    <link rel="stylesheet" href="style3.css">
    <link rel="stylesheet" href="style13.css">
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
                <a href="home.php" class="menu-item">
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
                </a>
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
                    <h1>Messages</h1>
                </div>
                
                <div class="user-menu">
                    <div class="notification-icon">
                        <a href="message.php"> <i class="fas fa-bell"></i></a>
                       
                        <span class="notification-badge">1</span>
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
?>
</div>
                        <div class="user-info">
                            <div class="user-name"><?= $h['Name']; ?></div>
                            <div class="user-role"><?= $h['Department']; ?> Department</div>
                        </div>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
            </div>
            
            <!-- Message Content -->
            <div class="message-content">
                <div class="message-card">
                    <span class="message-emoji">💸</span>
                    <h2 class="message-title">Message from institution</h2>
                    <p class="message-text">
                        <td>
    🙏<?= !empty($h['Comments']) 
        ? $h['Comments'] 
        : '💤 Your salary has not yet been processed 🕒 🙏'; 
    ?>
</td>
 ⏳<br>
                         
                    </p>
                    
                    <div class="message-details">
                        <div class="detail-item">
                            <span class="detail-label">Expected Date:</span>
                            <span class="detail-value">November 28, 2023</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Status:</span>
                            <span class="detail-value" style="color: #ffc107;">Processing</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Amount:</span>
                            <span class="detail-value" style="color: #28a745;">KSh 45,820</span>
                        </div>
                    </div>
                    
                    <div class="message-actions">
                        <button class="btn-message btn-primary">
                            <i class="fas fa-check-circle me-2"></i>Got It
                        </button>
                        <button class="btn-message btn-outline">
                            <i class="fas fa-question-circle me-2"></i>Need Help?
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

   <script src="script3.js"></script>
</body>
</html>