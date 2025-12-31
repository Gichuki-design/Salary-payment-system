<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Murang'a Payment System</title>
    <link rel="stylesheet" href="style3.css">
    <link rel="stylesheet" href="style14.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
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
                <a href="adminhome.php" class="menu-item active">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
                <a href="admintable.php" class="menu-item">
                    <i class="fas fa-users"></i>
                    <span>Employees</span>
                </a>
                <a href="payroll.php" class="menu-item">
                    <i class="fas fa-money-bill-wave"></i>
                    <span>Payroll</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-chart-line"></i>
                    <span>Financial Reports</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-envelope"></i>
                    <span>Messages</span>
                    <span class="badge">3</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-cog"></i>
                    <span>System Settings</span>
                </a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Header -->
            <div class="top-header">
                <div class="page-title">
                    <h1>Admin Dashboard</h1>
                </div>
                
                <div class="user-menu">
                    <div class="notification-icon">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">5</span>
                    </div>
                    
                    <div class="user-profile">
                        <div class="avatar">AD</div>
                        <div class="user-info">
                            <div class="user-name">Admin User</div>
                            <div class="user-role">System Administrator</div>
                        </div>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
            </div>
            
            <!-- Dashboard Content -->
            <div class="dashboard-content">
                <!-- Page Header -->
                <div class="page-header">
                    <div class="page-title-section">
                        <h1>System Overview</h1>
                        <p>Welcome back! Here's what's happening with your system today.</p>
                    </div>
                    <div class="header-actions">
                        <button class="btn btn-light me-2">
                            <i class="fas fa-sync-alt me-2"></i>Refresh
                        </button>
                        <button class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>New Task
                        </button>
                    </div>
                </div>
                
                <!-- Stats Grid -->
                <div class="stats-grid">
                    <div class="stat-card employees">
                        <div class="stat-icon employees">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-value">142</div>
                        <div class="stat-label">Total Employees</div>
                        <div class="stat-change change-positive">
                            <i class="fas fa-arrow-up"></i> 8 new this month
                        </div>
                    </div>
                    
                    <div class="stat-card payroll">
                        <div class="stat-icon payroll">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="stat-value">KSh 6.2M</div>
                        <div class="stat-label">Monthly Payroll</div>
                        <div class="stat-change change-positive">
                            <i class="fas fa-arrow-up"></i> 12.5% increase
                        </div>
                    </div>
                    
                    <div class="stat-card revenue">
                        <div class="stat-icon revenue">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="stat-value">KSh 4.8M</div>
                        <div class="stat-label">System Revenue</div>
                        <div class="stat-change change-positive">
                            <i class="fas fa-arrow-up"></i> 8.3% growth
                        </div>
                    </div>
                    
                    <div class="stat-card pending">
                        <div class="stat-icon pending">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-value">23</div>
                        <div class="stat-label">Pending Tasks</div>
                        <div class="stat-change change-negative">
                            <i class="fas fa-arrow-up"></i> 5 urgent
                        </div>
                    </div>
                </div>
                
                <!-- System Status -->
                <div class="system-status">
                    <div class="status-card">
                        <h4>Payment System</h4>
                        <p><span class="status-indicator status-online"></span> Operational</p>
                    </div>
                    <div class="status-card">
                        <h4>Database</h4>
                        <p><span class="status-indicator status-online"></span> Running</p>
                    </div>
                    <div class="status-card">
                        <h4>Backup System</h4>
                        <p><span class="status-indicator status-warning"></span> Needs Attention</p>
                    </div>
                    <div class="status-card">
                        <h4>Security</h4>
                        <p><span class="status-indicator status-online"></span> Active</p>
                    </div>
                </div>
                
                <!-- Dashboard Grid -->
                <div class="dashboard-grid">
                    <!-- Revenue Chart -->
                    <div class="dashboard-card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-chart-bar text-primary"></i>
                                Revenue Overview - 2023
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="chart-container">
                                <canvas id="revenueChart"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Actions -->
                    <div class="dashboard-card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-bolt text-warning"></i>
                                Quick Actions
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="quick-actions">
                                <div class="action-item">
                                    <div class="action-icon" style="background: #667eea;">
                                        <i class="fas fa-user-plus"></i>
                                    </div>
                                    <div class="action-info">
                                        <h4>Add Employee</h4>
                                        <p>Register new staff member</p>
                                    </div>
                                </div>
                                
                                <div class="action-item">
                                    <div class="action-icon" style="background: #28a745;">
                                        <i class="fas fa-calculator"></i>
                                    </div>
                                    <div class="action-info">
                                        <h4>Process Payroll</h4>
                                        <p>Run salary calculations</p>
                                    </div>
                                </div>
                                
                                <div class="action-item">
                                    <div class="action-icon" style="background: #ffc107;">
                                        <i class="fas fa-file-invoice"></i>
                                    </div>
                                    <div class="action-info">
                                        <h4>Generate Reports</h4>
                                        <p>Create financial statements</p>
                                    </div>
                                </div>
                                
                                <div class="action-item">
                                    <div class="action-icon" style="background: #dc3545;">
                                        <i class="fas fa-cog"></i>
                                    </div>
                                    <div class="action-info">
                                        <h4>System Settings</h4>
                                        <p>Configure system parameters</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Activity -->
                <div class="recent-activity">
                    <div class="dashboard-card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-history text-info"></i>
                                Recent Activity
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="activity-list">
                                <div class="activity-item">
                                    <div class="activity-icon success">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div class="activity-content">
                                        <p>October payroll processed successfully</p>
                                        <div class="activity-time">2 hours ago</div>
                                    </div>
                                </div>
                                
                                <div class="activity-item">
                                    <div class="activity-icon warning">
                                        <i class="fas fa-exclamation"></i>
                                    </div>
                                    <div class="activity-content">
                                        <p>3 employees pending document verification</p>
                                        <div class="activity-time">5 hours ago</div>
                                    </div>
                                </div>
                                
                                <div class="activity-item">
                                    <div class="activity-icon info">
                                        <i class="fas fa-info"></i>
                                    </div>
                                    <div class="activity-content">
                                        <p>System backup completed</p>
                                        <div class="activity-time">Yesterday</div>
                                    </div>
                                </div>
                                
                                <div class="activity-item">
                                    <div class="activity-icon danger">
                                        <i class="fas fa-times"></i>
                                    </div>
                                    <div class="activity-content">
                                        <p>Failed login attempt from unknown IP</p>
                                        <div class="activity-time">2 days ago</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    

   <script src="script3.js"></script>
   <script src="script5.js"></script>
</body>
</html>