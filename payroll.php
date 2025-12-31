<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payroll Management - Murang'a Payment System</title>
    <link rel="stylesheet" href="style3.css">
    <link rel="stylesheet" href="style15.css">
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
                <a href="adminhome.php" class="menu-item">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
                <a href="admintable.php" class="menu-item">
                    <i class="fas fa-users"></i>
                    <span>Employees</span>
                </a>
                <a href="payroll.php" class="menu-item active">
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
                    <h1>Payroll Management</h1>
                </div>
                
                <div class="user-menu">
                    <div class="notification-icon">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">3</span>
                    </div>
                    
                    <div class="user-profile">
                        <div class="avatar">AD</div>
                        <div class="user-info">
                            <div class="user-name">Admin User</div>
                            <div class="user-role">Payroll Manager</div>
                        </div>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
            </div>
            
            <!-- Payroll Content -->
            <div class="payroll-content">
                <!-- Page Header -->
                <div class="page-header">
                    <div class="page-title-section">
                        <h1>Payroll Management System</h1>
                        <p>Manage employee salaries, deductions, and payroll processing</p>
                    </div>
                    <div class="header-actions">
                        <button class="btn btn-light me-2">
                            <i class="fas fa-download me-2"></i>Export
                        </button>
                        <button class="btn btn-primary">
                            <i class="fas fa-play me-2"></i>Run Payroll
                        </button>
                    </div>
                </div>
                
                <!-- Payroll Stats -->
                <div class="payroll-stats">
                    <div class="stat-card processed">
                        <div class="stat-icon processed">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-value">118</div>
                        <div class="stat-label">Employees Processed</div>
                    </div>
                    
                    <div class="stat-card pending">
                        <div class="stat-icon pending">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-value">24</div>
                        <div class="stat-label">Pending Processing</div>
                    </div>
                    
                    <div class="stat-card amount">
                        <div class="stat-icon amount">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="stat-value">KSh 6.2M</div>
                        <div class="stat-label">Total Payroll Amount</div>
                    </div>
                    
                    <div class="stat-card tax">
                        <div class="stat-icon tax">
                            <i class="fas fa-receipt"></i>
                        </div>
                        <div class="stat-value">KSh 1.1M</div>
                        <div class="stat-label">Total Tax Deductions</div>
                    </div>
                </div>
                
                <!-- Payroll Actions -->
                <div class="payroll-actions">
                    <div class="action-card">
                        <div class="action-icon" style="background: #28a745;">
                            <i class="fas fa-calculator"></i>
                        </div>
                        <div class="action-title">Calculate Payroll</div>
                        <div class="action-description">Run salary calculations for all employees</div>
                        <button class="btn btn-success btn-sm">
                            <i class="fas fa-play me-1"></i> Start
                        </button>
                    </div>
                    
                    <div class="action-card">
                        <div class="action-icon" style="background: #17a2b8;">
                            <i class="fas fa-file-import"></i>
                        </div>
                        <div class="action-title">Import Data</div>
                        <div class="action-description">Import employee hours and adjustments</div>
                        <button class="btn btn-info btn-sm">
                            <i class="fas fa-upload me-1"></i> Import
                        </button>
                    </div>
                    
                    <div class="action-card">
                        <div class="action-icon" style="background: #ffc107;">
                            <i class="fas fa-file-export"></i>
                        </div>
                        <div class="action-title">Export Reports</div>
                        <div class="action-description">Generate payroll reports and documents</div>
                        <button class="btn btn-warning btn-sm">
                            <i class="fas fa-download me-1"></i> Export
                        </button>
                    </div>
                    
                    <div class="action-card">
                        <div class="action-icon" style="background: #dc3545;">
                            <i class="fas fa-cog"></i>
                        </div>
                        <div class="action-title">Payroll Settings</div>
                        <div class="action-description">Configure tax rates and deductions</div>
                        <button class="btn btn-danger btn-sm">
                            <i class="fas fa-sliders-h me-1"></i> Configure
                        </button>
                    </div>
                </div>
                
                <!-- Payroll Controls -->
                <div class="payroll-controls">
                    <div class="control-group">
                        <span class="control-label">Pay Period:</span>
                        <select class="control-select">
                            <option>November 2023</option>
                            <option>October 2023</option>
                            <option>September 2023</option>
                            <option>August 2023</option>
                        </select>
                    </div>
                    
                    <div class="control-group">
                        <span class="control-label">Department:</span>
                        <select class="control-select">
                            <option>All Departments</option>
                            <option>Finance</option>
                            <option>HR</option>
                            <option>IT</option>
                            <option>Operations</option>
                        </select>
                    </div>
                    
                    <div class="control-group">
                        <span class="control-label">Status:</span>
                        <select class="control-select">
                            <option>All Status</option>
                            <option>Processed</option>
                            <option>Pending</option>
                            <option>Processing</option>
                        </select>
                    </div>
                    
                    <button class="btn btn-primary">
                        <i class="fas fa-filter me-2"></i>Apply Filters
                    </button>
                </div>
                
                <!-- Payroll Table -->
                <div class="payroll-table">
                    <div class="table-header">
                        <h3 class="table-title">
                            <i class="fas fa-list text-primary"></i>
                            Employee Payroll - November 2023
                        </h3>
                    </div>
                    <div class="table-container">
                        <div class="table-responsive">
                            <table class="payroll-history">
                                <thead>
                                    <tr>
                                        <th>Employee</th>
                                        <th>Department</th>
                                        <th>Basic Salary</th>
                                        <th>Allowances</th>
                                        <th>Deductions</th>
                                        <th>Net Pay</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>John Mwangi</td>
                                        <td>Finance</td>
                                        <td>KSh 60,000</td>
                                        <td>KSh 8,500</td>
                                        <td>KSh 22,680</td>
                                        <td><strong>KSh 45,820</strong></td>
                                        <td><span class="status-badge status-processed">Processed</span></td>
                                        <td>
                                            <div class="table-actions">
                                                <button class="table-btn table-btn-primary">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="table-btn table-btn-outline">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Sarah Kimani</td>
                                        <td>HR</td>
                                        <td>KSh 75,000</td>
                                        <td>KSh 10,000</td>
                                        <td>KSh 28,450</td>
                                        <td><strong>KSh 56,550</strong></td>
                                        <td><span class="status-badge status-processed">Processed</span></td>
                                        <td>
                                            <div class="table-actions">
                                                <button class="table-btn table-btn-primary">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="table-btn table-btn-outline">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>David Ochieng</td>
                                        <td>IT</td>
                                        <td>KSh 80,000</td>
                                        <td>KSh 12,000</td>
                                        <td>KSh 30,200</td>
                                        <td><strong>KSh 61,800</strong></td>
                                        <td><span class="status-badge status-pending">Pending</span></td>
                                        <td>
                                            <div class="table-actions">
                                                <button class="table-btn table-btn-primary">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="table-btn table-btn-outline">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Grace Wambui</td>
                                        <td>Operations</td>
                                        <td>KSh 55,000</td>
                                        <td>KSh 7,500</td>
                                        <td>KSh 20,800</td>
                                        <td><strong>KSh 41,700</strong></td>
                                        <td><span class="status-badge status-processing">Processing</span></td>
                                        <td>
                                            <div class="table-actions">
                                                <button class="table-btn table-btn-primary">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="table-btn table-btn-outline">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Michael Njoroge</td>
                                        <td>Finance</td>
                                        <td>KSh 65,000</td>
                                        <td>KSh 9,000</td>
                                        <td>KSh 24,500</td>
                                        <td><strong>KSh 49,500</strong></td>
                                        <td><span class="status-badge status-pending">Pending</span></td>
                                        <td>
                                            <div class="table-actions">
                                                <button class="table-btn table-btn-primary">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="table-btn table-btn-outline">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Batch Processing -->
                <div class="batch-processing">
                    <div class="batch-header">
                        <h3 class="batch-title">
                            <i class="fas fa-cogs text-warning me-2"></i>
                            Batch Processing Status
                        </h3>
                        <span class="text-muted">Processing: 65% Complete</span>
                    </div>
                    
                    <div class="progress-container">
                        <div class="progress-bar" style="width: 65%"></div>
                    </div>
                    
                    <div class="progress-info">
                        <span>Processed: 92/142 employees</span>
                        <span>Remaining: 50 employees</span>
                    </div>
                    
                    <div class="d-flex gap-2 mt-3">
                        <button class="btn btn-success btn-sm">
                            <i class="fas fa-play me-1"></i> Resume
                        </button>
                        <button class="btn btn-warning btn-sm">
                            <i class="fas fa-pause me-1"></i> Pause
                        </button>
                        <button class="btn btn-danger btn-sm">
                            <i class="fas fa-stop me-1"></i> Stop
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

   <script src="script3.js"></script>
</body>
</html>