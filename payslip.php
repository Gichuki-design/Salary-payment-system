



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
    <title>Payslips - Murang'a Payment System</title>
    <link rel="stylesheet" href="style3.css">
    <link rel="stylesheet" href="style9.css">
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
                <a href="payslip.php" class="menu-item active">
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
                <a href="support.php" class="menu-item">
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
                    <h1>Payslips</h1>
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
                            <div class="user-name"><?= $h[1]; ?></div>
                            <div class="user-role"><?= $h[7]; ?> Department</div>
                        </div>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
            </div>
            
            <!-- Payslips Content -->
            <div class="payslips-content">
                <!-- Page Header -->
                <div class="page-header">
                    <div class="page-title-section">
                        <h1>Payslip Management</h1>
                        <p>View and download your salary payslips</p>
                    </div>
                    <div class="header-actions">
                        <button class="btn btn-light">
                            <i class="fas fa-print me-2"></i>Print All
                        </button>
                    </div>
                </div>
                
                <!-- Summary Cards -->
                <div class="summary-cards">
                    <div class="summary-card">
                        <div class="summary-icon bg-primary text-white">
                            <i class="fas fa-file-invoice"></i>
                        </div>
                        <div class="summary-value">12</div>
                        <div class="summary-label">Total Payslips</div>
                    </div>
                    
                    <div class="summary-card">
                        <div class="summary-icon bg-success text-white">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="summary-value">KSh 549,840</div>
                        <div class="summary-label">Year-to-Date Earnings</div>
                    </div>
                    
                    <div class="summary-card">
                        <div class="summary-icon bg-info text-white">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="summary-value">28 Nov</div>
                        <div class="summary-label">Next Payment</div>
                    </div>
                    
                    <div class="summary-card">
                        <div class="summary-icon bg-warning text-white">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="summary-value">1</div>
                        <div class="summary-label">Pending</div>
                    </div>
                </div>
                
                <!-- Filters -->
                <div class="payslip-filters">
                    <div class="filter-group">
                        <span class="filter-label">Year:</span>
                        <select class="filter-select">
                            <option>2023</option>
                            <option>2022</option>
                            <option>2021</option>
                            <option>2020</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <span class="filter-label">Month:</span>
                        <select class="filter-select">
                            <option>All Months</option>
                            <option>January</option>
                            <option>February</option>
                            <option>March</option>
                            <option>April</option>
                            <option>May</option>
                            <option>June</option>
                            <option>July</option>
                            <option>August</option>
                            <option>September</option>
                            <option>October</option>
                            <option>November</option>
                            <option>December</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <span class="filter-label">Status:</span>
                        <select class="filter-select">
                            <option>All Status</option>
                            <option>Paid</option>
                            <option>Pending</option>
                            <option>Processing</option>
                        </select>
                    </div>
                    
                    <button class="btn btn-primary">
                        <i class="fas fa-filter me-2"></i>Apply Filters
                    </button>
                </div>
                
                <!-- Recent Payslips -->
                <div class="payslips-grid">
                    <!-- Current Month Payslip -->
                    <div class="payslip-card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-file-invoice-dollar text-primary"></i>
                                Current Payslip
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="payslip-header">
                                <div class="payslip-info">
                                    <h3>October 2023</h3>
                                    <div class="payslip-period">Period: 1 Oct - 31 Oct 2023</div>
                                    <div class="payslip-amount">KSh 45,820</div>
                                </div>
                                <div class="payslip-status status-paid">Paid</div>
                            </div>
                            
                            <div class="payslip-details">
                                <div class="detail-item">
                                    <span class="detail-label">Basic Salary:</span>
                                    <span class="detail-value">KSh 60,000</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Allowances:</span>
                                    <span class="detail-value">KSh 8,500</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Overtime:</span>
                                    <span class="detail-value">KSh 0</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Deductions:</span>
                                    <span class="detail-value text-danger">-KSh 22,680</span>
                                </div>
                            </div>
                            
                            <div class="payslip-actions">
                                <button class="action-btn action-btn-primary">
                                    <i class="fas fa-download"></i>
                                    Download
                                </button>
                                <button class="action-btn action-btn-outline">
                                    <i class="fas fa-print"></i>
                                    Print
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Previous Month Payslip -->
                    <div class="payslip-card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-file-invoice text-success"></i>
                                Previous Payslip
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="payslip-header">
                                <div class="payslip-info">
                                    <h3>September 2023</h3>
                                    <div class="payslip-period">Period: 1 Sep - 30 Sep 2023</div>
                                    <div class="payslip-amount">KSh 45,120</div>
                                </div>
                                <div class="payslip-status status-paid">Paid</div>
                            </div>
                            
                            <div class="payslip-details">
                                <div class="detail-item">
                                    <span class="detail-label">Basic Salary:</span>
                                    <span class="detail-value">KSh 60,000</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Allowances:</span>
                                    <span class="detail-value">KSh 7,800</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Overtime:</span>
                                    <span class="detail-value">KSh 1,000</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Deductions:</span>
                                    <span class="detail-value text-danger">-KSh 23,680</span>
                                </div>
                            </div>
                            
                            <div class="payslip-actions">
                                <button class="action-btn action-btn-primary">
                                    <i class="fas fa-download"></i>
                                    Download
                                </button>
                                <button class="action-btn action-btn-outline">
                                    <i class="fas fa-print"></i>
                                    Print
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Next Month Payslip -->
                    <div class="payslip-card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-clock text-warning"></i>
                                Upcoming Payslip
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="payslip-header">
                                <div class="payslip-info">
                                    <h3>November 2023</h3>
                                    <div class="payslip-period">Period: 1 Nov - 30 Nov 2023</div>
                                    <div class="payslip-amount">KSh 46,250</div>
                                </div>
                                <div class="payslip-status status-pending">Pending</div>
                            </div>
                            
                            <div class="payslip-details">
                                <div class="detail-item">
                                    <span class="detail-label">Basic Salary:</span>
                                    <span class="detail-value">KSh 60,000</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Allowances:</span>
                                    <span class="detail-value">KSh 9,300</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Overtime:</span>
                                    <span class="detail-value">KSh 1,500</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Deductions:</span>
                                    <span class="detail-value text-danger">-KSh 24,550</span>
                                </div>
                            </div>
                            
                            <div class="payslip-actions">
                                <button class="action-btn action-btn-outline" disabled>
                                    <i class="fas fa-clock"></i>
                                    Processing
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Year Summary Card -->
                    <div class="payslip-card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-chart-bar text-info"></i>
                                2023 Summary
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="payslip-details">
                                <div class="detail-item">
                                    <span class="detail-label">Total Earnings:</span>
                                    <span class="detail-value">KSh 549,840</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Total Deductions:</span>
                                    <span class="detail-value text-danger">KSh 272,160</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Net Pay:</span>
                                    <span class="detail-value text-success">KSh 277,680</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Tax Paid:</span>
                                    <span class="detail-value">KSh 98,450</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Pension Contributions:</span>
                                    <span class="detail-value">KSh 65,820</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Insurance:</span>
                                    <span class="detail-value">KSh 32,910</span>
                                </div>
                            </div>
                            
                            <div class="payslip-actions">
                                <button class="action-btn action-btn-primary">
                                    <i class="fas fa-download"></i>
                                    Download Report
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Payslip History -->
                <div class="payslip-history">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-history text-secondary"></i>
                                Payslip History
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="history-table">
                                    <thead>
                                        <tr>
                                            <th>Period</th>
                                            <th>Payment Date</th>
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
                                            <td>October 2023</td>
                                            <td>28 Oct 2023</td>
                                            <td>KSh 60,000</td>
                                            <td>KSh 8,500</td>
                                            <td>KSh 22,680</td>
                                            <td class="text-success">KSh 45,820</td>
                                            <td><span class="payslip-status status-paid">Paid</span></td>
                                            <td>
                                                <div class="table-actions">
                                                    <button class="table-btn table-btn-primary">
                                                        <i class="fas fa-download"></i>
                                                    </button>
                                                    <button class="table-btn table-btn-outline">
                                                        <i class="fas fa-print"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>September 2023</td>
                                            <td>28 Sep 2023</td>
                                            <td>KSh 60,000</td>
                                            <td>KSh 7,800</td>
                                            <td>KSh 23,680</td>
                                            <td class="text-success">KSh 45,120</td>
                                            <td><span class="payslip-status status-paid">Paid</span></td>
                                            <td>
                                                <div class="table-actions">
                                                    <button class="table-btn table-btn-primary">
                                                        <i class="fas fa-download"></i>
                                                    </button>
                                                    <button class="table-btn table-btn-outline">
                                                        <i class="fas fa-print"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>August 2023</td>
                                            <td>28 Aug 2023</td>
                                            <td>KSh 60,000</td>
                                            <td>KSh 8,200</td>
                                            <td>KSh 22,950</td>
                                            <td class="text-success">KSh 45,250</td>
                                            <td><span class="payslip-status status-paid">Paid</span></td>
                                            <td>
                                                <div class="table-actions">
                                                    <button class="table-btn table-btn-primary">
                                                        <i class="fas fa-download"></i>
                                                    </button>
                                                    <button class="table-btn table-btn-outline">
                                                        <i class="fas fa-print"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>July 2023</td>
                                            <td>28 Jul 2023</td>
                                            <td>KSh 60,000</td>
                                            <td>KSh 8,000</td>
                                            <td>KSh 23,100</td>
                                            <td class="text-success">KSh 44,900</td>
                                            <td><span class="payslip-status status-paid">Paid</span></td>
                                            <td>
                                                <div class="table-actions">
                                                    <button class="table-btn table-btn-primary">
                                                        <i class="fas fa-download"></i>
                                                    </button>
                                                    <button class="table-btn table-btn-outline">
                                                        <i class="fas fa-print"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>June 2023</td>
                                            <td>28 Jun 2023</td>
                                            <td>KSh 60,000</td>
                                            <td>KSh 7,500</td>
                                            <td>KSh 22,800</td>
                                            <td class="text-success">KSh 44,700</td>
                                            <td><span class="payslip-status status-paid">Paid</span></td>
                                            <td>
                                                <div class="table-actions">
                                                    <button class="table-btn table-btn-primary">
                                                        <i class="fas fa-download"></i>
                                                    </button>
                                                    <button class="table-btn table-btn-outline">
                                                        <i class="fas fa-print"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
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