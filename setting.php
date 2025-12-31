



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
    <title>Settings - Murang'a Payment System</title>
    <link rel="stylesheet" href="style3.css">
    <link rel="stylesheet" href="style11.css">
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
                <a href="setting.php" class="menu-item active">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-question-circle"></i>
                    <span>Help & Support</span>
                </a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Header -->
            <div class="top-header">
                <div class="page-title">
                    <h1>Settings</h1>
                </div>
                
                <div class="user-menu">
                    <div class="notification-icon">
                         <a href="message.php"> <i class="fas fa-bell"></i></a>
                         <a href="message.php"> <span class="notification-badge">3</span></i></a>
                    </div>
                    
                    <div class="user-profile">
                        <div class="avatar">JM</div>
                        <div class="user-info">
                            <div class="user-name"><?= $h[1]; ?></div>
                            <div class="user-role"><?= $h[7]; ?> Department</div>
                        </div>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
            </div>
            
            <!-- Settings Content -->
            <div class="settings-content">
                <!-- Page Header -->
                <div class="page-header">
                    <div class="page-title-section">
                        <h1>Account Settings</h1>
                        <p>Manage your account preferences and security settings</p>
                    </div>
                    <div class="header-actions">
                        <button class="btn btn-light">
                            <i class="fas fa-save me-2"></i>Save Changes
                        </button>
                    </div>
                </div>
                
                <!-- Settings Grid -->
                <div class="settings-grid">
                    <!-- Settings Sidebar -->
                    <div class="settings-sidebar">
                        <ul class="settings-nav">
                            <li class="settings-nav-item">
                                <a href="#" class="settings-nav-link active">
                                    <span class="settings-nav-icon">
                                        <i class="fas fa-user-cog"></i>
                                    </span>
                                    <span>Account Settings</span>
                                </a>
                            </li>
                            <li class="settings-nav-item">
                                <a href="#" class="settings-nav-link">
                                    <span class="settings-nav-icon">
                                        <i class="fas fa-bell"></i>
                                    </span>
                                    <span>Notifications</span>
                                </a>
                            </li>
                            <li class="settings-nav-item">
                                <a href="#" class="settings-nav-link">
                                    <span class="settings-nav-icon">
                                        <i class="fas fa-shield-alt"></i>
                                    </span>
                                    <span>Security</span>
                                </a>
                            </li>
                            <li class="settings-nav-item">
                                <a href="#" class="settings-nav-link">
                                    <span class="settings-nav-icon">
                                        <i class="fas fa-palette"></i>
                                    </span>
                                    <span>Appearance</span>
                                </a>
                            </li>
                            <li class="settings-nav-item">
                                <a href="#" class="settings-nav-link">
                                    <span class="settings-nav-icon">
                                        <i class="fas fa-language"></i>
                                    </span>
                                    <span>Language</span>
                                </a>
                            </li>
                            <li class="settings-nav-item">
                                <a href="#" class="settings-nav-link">
                                    <span class="settings-nav-icon">
                                        <i class="fas fa-download"></i>
                                    </span>
                                    <span>Data & Export</span>
                                </a>
                            </li>
                            <li class="settings-nav-item">
                                <a href="#" class="settings-nav-link">
                                    <span class="settings-nav-icon">
                                        <i class="fas fa-question-circle"></i>
                                    </span>
                                    <span>Help & Support</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                    
                    <!-- Settings Main Content -->
                    <div class="settings-main">
                        <!-- Account Settings -->
                        <div class="settings-card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-user-cog text-primary"></i>
                                    Account Information
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="settings-row">
                                    <div class="form-group">
                                        <label class="form-label">First Name</label>
                                        <input type="text" class="form-control" value="<?= explode(' ', $h[1])[0]; ?>">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Last Name</label>
                                        <input type="text" class="form-control" value="<?= explode(' ', $h[1])[1] ?? ''; ?>">
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" class="form-control" value="<?= $h[3]; ?>">
                                </div>
                                
                                <div class="settings-row">
                                    <div class="form-group">
                                        <label class="form-label">Phone Number</label>
                                        <input type="text" class="form-control" value="<?= (substr($h[2], 0, 1) == '0') ? $h[2] : '0' . $h[2]; ?>"
>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Department</label>
                                        <input type="text" class="form-control" value="<?= $h[4]; ?>" readonly>
                                    </div>
                                </div>
                                
                                <div class="action-buttons">
                                    <button class="btn-settings btn-primary">
                                        <i class="fas fa-save me-2"></i>Save Changes
                                    </button>
                                    <button class="btn-settings btn-outline">
                                        Cancel
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Notification Settings -->
                        <div class="settings-card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-bell text-warning"></i>
                                    Notification Preferences
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="toggle-item">
                                    <div class="toggle-info">
                                        <h4>Email Notifications</h4>
                                        <p>Receive important updates via email</p>
                                    </div>
                                    <label class="toggle-switch">
                                        <input type="checkbox" checked>
                                        <span class="toggle-slider"></span>
                                    </label>
                                </div>
                                
                                <div class="toggle-item">
                                    <div class="toggle-info">
                                        <h4>Push Notifications</h4>
                                        <p>Get instant alerts on your device</p>
                                    </div>
                                    <label class="toggle-switch">
                                        <input type="checkbox" checked>
                                        <span class="toggle-slider"></span>
                                    </label>
                                </div>
                                
                                <div class="toggle-item">
                                    <div class="toggle-info">
                                        <h4>Salary Alerts</h4>
                                        <p>Notify me when salary is processed</p>
                                    </div>
                                    <label class="toggle-switch">
                                        <input type="checkbox" checked>
                                        <span class="toggle-slider"></span>
                                    </label>
                                </div>
                                
                                <div class="toggle-item">
                                    <div class="toggle-info">
                                        <h4>Payslip Ready</h4>
                                        <p>Alert when new payslip is available</p>
                                    </div>
                                    <label class="toggle-switch">
                                        <input type="checkbox">
                                        <span class="toggle-slider"></span>
                                    </label>
                                </div>
                                
                                <div class="toggle-item">
                                    <div class="toggle-info">
                                        <h4>Tax Reminders</h4>
                                        <p>Remind me about tax deadlines</p>
                                    </div>
                                    <label class="toggle-switch">
                                        <input type="checkbox" checked>
                                        <span class="toggle-slider"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Security Settings -->
                        <div class="settings-card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-shield-alt text-success"></i>
                                    Security Settings
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="security-item">
                                    <div class="security-icon">
                                        <i class="fas fa-lock"></i>
                                    </div>
                                    <div class="security-info">
                                        <h4>Two-Factor Authentication</h4>
                                        <p>Add an extra layer of security to your account</p>
                                    </div>
                                    <div class="security-status status-enabled">Enabled</div>
                                </div>
                                
                                <div class="security-item">
                                    <div class="security-icon">
                                        <i class="fas fa-key"></i>
                                    </div>
                                    <div class="security-info">
                                        <h4>Password</h4>
                                        <p>Last changed 3 months ago</p>
                                    </div>
                                    <button class="btn-settings btn-outline">Change</button>
                                </div>
                                
                                <div class="security-item">
                                    <div class="security-icon">
                                        <i class="fas fa-mobile-alt"></i>
                                    </div>
                                    <div class="security-info">
                                        <h4>Device Management</h4>
                                        <p>Manage devices linked to your account</p>
                                    </div>
                                    <button class="btn-settings btn-outline">Manage</button>
                                </div>
                                
                                <div class="security-item">
                                    <div class="security-icon">
                                        <i class="fas fa-history"></i>
                                    </div>
                                    <div class="security-info">
                                        <h4>Login History</h4>
                                        <p>View your recent account activity</p>
                                    </div>
                                    <button class="btn-settings btn-outline">View</button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Preferences -->
                        <div class="settings-card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-palette text-info"></i>
                                    Display Preferences
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="preference-item">
                                    <div class="preference-info">
                                        <h4>Theme</h4>
                                        <p>Choose your preferred interface theme</p>
                                    </div>
                                    <select class="preference-select">
                                        <option>Light</option>
                                        <option>Dark</option>
                                        <option>System Default</option>
                                    </select>
                                </div>
                                
                                <div class="preference-item">
                                    <div class="preference-info">
                                        <h4>Language</h4>
                                        <p>Select your preferred language</p>
                                    </div>
                                    <select class="preference-select">
                                        <option>English</option>
                                        <option>Swahili</option>
                                        <option>French</option>
                                    </select>
                                </div>
                                
                                <div class="preference-item">
                                    <div class="preference-info">
                                        <h4>Currency</h4>
                                        <p>Default currency for displays</p>
                                    </div>
                                    <select class="preference-select">
                                        <option>Kenyan Shilling (KSh)</option>
                                        <option>US Dollar ($)</option>
                                        <option>Euro (€)</option>
                                    </select>
                                </div>
                                
                                <div class="preference-item">
                                    <div class="preference-info">
                                        <h4>Date Format</h4>
                                        <p>How dates are displayed</p>
                                    </div>
                                    <select class="preference-select">
                                        <option>DD/MM/YYYY</option>
                                        <option>MM/DD/YYYY</option>
                                        <option>YYYY-MM-DD</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Danger Zone -->
                        <div class="settings-card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-exclamation-triangle text-danger"></i>
                                    Danger Zone
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="danger-zone">
                                    <h4>Delete Account</h4>
                                    <p>Once you delete your account, there is no going back. Please be certain.</p>
                                    <button class="btn-danger">
                                        <i class="fas fa-trash me-2"></i>Delete Account
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

   <script src="script3.js"></script>
</body>
</html>