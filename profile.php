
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
        reg.IdNumber,
        reg.RegNumber, 
        reg.Department, 
        reg.Position,
        reg.Image, 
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
    <title>My Profile - Murang'a Payment System</title>
    <link rel="stylesheet" href="style3.css">
    <link rel="stylesheet" href="style8.css">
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
                <a href="profile.php" class="menu-item active">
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
                    <h1>My Profile</h1>
                </div>
                
                <div class="user-menu">
                    <div class="notification-icon">
                         <a href="message.php"> <i class="fas fa-bell"></i></a>
                          <a href="message.php"> <span class="notification-badge">3</span></i></a>
                      
                    </div>
                    
                    <div class="user-profile">
                        < class="avatar"></<?php
                         $name = $h['Name'];
                         $words = explode(' ', trim($name));
                         $initials = '';

                         foreach ($words as $w) {
                         $initials .= strtoupper($w[0]);
}

echo $initials;
?>div>
                        <div class="user-info">
                            <div class="user-name"><?= $h['Name']; ?></div>
                            <div class="user-role"><?= $h['Department']; ?> Department</div>
                        </div>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
            </div>
            
            <!-- Profile Content -->
            <div class="profile-content">
                <!-- Profile Header -->
                <div class="profile-header">
                    <div class="profile-avatar">JM</div>
                    <div class="profile-info">
                        <h1><?= $h['Name']; ?></h1>
                        <p><?= $h['Department']; ?> Department • <?= $h['Position']; ?> Position</p>
                    
                        
                        <div class="profile-stats">
                            <div class="stat">
                                <div class="stat-value">3.5</div>
                                <div class="stat-label">Years</div>
                            </div>
                            <div class="stat">
                                <div class="stat-value">98%</div>
                                <div class="stat-label">Attendance</div>
                            </div>
                            <div class="stat">
                                <div class="stat-value">4.8</div>
                                <div class="stat-label">Rating</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Profile Grid -->
                <div class="profile-grid">
                    <!-- Personal Information Card -->
                    <div class="profile-card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-user text-primary"></i>
                                Personal Information
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="info-item">
                                <span class="info-label">Full Name</span>
                                <span class="info-value"><?= $h['Name']; ?></span>
                            </div>
                        
                            <div class="info-item">
                                <span class="info-label">Phone Number</span>
                                <span class="info-value">0<?= $h['Phone']; ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Email Address</span>
                                <span class="info-value"><?= $h['Email']; ?></span>
                            </div>
                         
                            <div class="info-item">
                                <span class="info-label">National ID</span>
                                <span class="info-value"><?= $h['IdNumber']; ?></span>
                            </div>
                            
                        </div>
                    </div>
                    
                    <!-- Image Gallery Card -->
                    <div class="profile-card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-images text-success"></i>
                                Profile 
                            </h3>
                        </div>
                        <div class="card-body">
                            <p class="text-muted mb-3">My profile picture</p>
                            
                            <div class="image-gallery">
                                <div class="gallery-item">
                                    <?php
                         $imagePath = "http://localhost/payment/images/" . trim($h['Image']);
                                  
                                        ?>
                              <img src="<?= $imagePath ?>" alt="User Image" width="200">

                                   

                                    <div class="gallery-overlay">
                                        <div class="gallery-title">Office Workspace</div>
                                        <div class="gallery-description">My current workstation</div>
                                    </div>
                                </div>
                                
                               
                                
                               
                              
                            </div>
                            
                           
                        </div>
                    </div>
                    
                    <!-- Skills & Competencies Card -->
                    <div class="profile-card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-chart-bar text-warning"></i>
                                Skills & Competencies
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="skill-item">
                                <span class="skill-name">Financial Analysis</span>
                                <div class="skill-bar">
                                    <div class="skill-progress bg-success" style="width: 90%"></div>
                                </div>
                                <span class="skill-percent">90%</span>
                            </div>
                            <div class="skill-item">
                                <span class="skill-name">Budget Planning</span>
                                <div class="skill-bar">
                                    <div class="skill-progress bg-info" style="width: 85%"></div>
                                </div>
                                <span class="skill-percent">85%</span>
                            </div>
                            <div class="skill-item">
                                <span class="skill-name">Team Leadership</span>
                                <div class="skill-bar">
                                    <div class="skill-progress bg-primary" style="width: 80%"></div>
                                </div>
                                <span class="skill-percent">80%</span>
                            </div>
                            <div class="skill-item">
                                <span class="skill-name">Report Writing</span>
                                <div class="skill-bar">
                                    <div class="skill-progress bg-warning" style="width: 75%"></div>
                                </div>
                                <span class="skill-percent">75%</span>
                            </div>
                            <div class="skill-item">
                                <span class="skill-name">Software Proficiency</span>
                                <div class="skill-bar">
                                    <div class="skill-progress bg-danger" style="width: 70%"></div>
                                </div>
                                <span class="skill-percent">70%</span>
                            </div>
                            
                        </div>
                    </div>
                    
                    <!-- Contact Information Card -->
                    <div class="profile-card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-address-book text-info"></i>
                                Contact Information
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="contact-methods">
                                <div class="contact-item">
                                    <div class="contact-icon">
                                        <i class="fas fa-phone"></i>
                                    </div>
                                    <div class="contact-details">
                                        <div class="contact-type">Work Phone</div>
                                        <div class="contact-value">+254 712 345 678</div>
                                    </div>
                                </div>
                                <div class="contact-item">
                                    <div class="contact-icon">
                                        <i class="fas fa-mobile-alt"></i>
                                    </div>
                                    <div class="contact-details">
                                        <div class="contact-type">Personal Phone</div>
                                        <div class="contact-value">0<?= $h['Phone']; ?></div>
                                    </div>
                                </div>
                                <div class="contact-item">
                                    <div class="contact-icon">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <div class="contact-details">
                                        <div class="contact-type">Work Email</div>
                                        <div class="contact-value">murang'apayment125@gmail.com</div>
                                    </div>
                                </div>
                                <div class="contact-item">
                                    <div class="contact-icon">
                                        <i class="fas fa-home"></i>
                                    </div>
                                    <div class="contact-details">
                                        <div class="contact-type">Address</div>
                                        <div class="contact-value">123 Main Street, Murang'a</div>
                                    </div>
                                </div>
                                
                                    
                                </div>
                            </div>
                            
                            </div>
                        </div>
                    </div>
                    
                    <!-- Documents Card -->
                    
                </div>
            </div>
        </div>
    </div>

   <script src="script3.js"></script>
</body>
</html>