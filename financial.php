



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
    <title>Financial Reports - Murang'a Payment System</title>
    <link rel="stylesheet" href="style3.css">
    <link rel="stylesheet" href="style10.css">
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
                <a href="financial.php" class="menu-item active">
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
                    <h1>Financial Reports</h1>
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
            
            <!-- Reports Content -->
            <div class="reports-content">
                <!-- Page Header -->
                <div class="page-header">
                    <div class="page-title-section">
                        <h1>Financial Reports & Analytics</h1>
                        <p>Comprehensive view of your financial data and trends</p>
                    </div>
                    <div class="header-actions">
                        <button class="btn btn-light">
                            <i class="fas fa-download me-2"></i>Export All
                        </button>
                    </div>
                </div>
                
                <!-- Summary Cards -->
                <div class="summary-cards">
                    <div class="summary-card">
                        <div class="summary-icon bg-primary text-white">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="summary-value">KSh 549,840</div>
                        <div class="summary-label">Year-to-Date Earnings</div>
                    </div>
                    
                    <div class="summary-card">
                        <div class="summary-icon bg-success text-white">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="summary-value trend-up">+8.5%</div>
                        <div class="summary-label">Growth vs Last Year</div>
                    </div>
                    
                    <div class="summary-card">
                        <div class="summary-icon bg-info text-white">
                            <i class="fas fa-piggy-bank"></i>
                        </div>
                        <div class="summary-value">KSh 127,500</div>
                        <div class="summary-label">Total Savings</div>
                    </div>
                    
                    <div class="summary-card">
                        <div class="summary-icon bg-warning text-white">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                        <div class="summary-value">12</div>
                        <div class="summary-label">Reports Generated</div>
                    </div>
                </div>
                
                <!-- Reports Grid -->
                <div class="reports-grid">
                    <!-- Income Chart -->
                    <div class="report-card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-chart-bar text-primary"></i>
                                Income Trends - 2023
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="chart-container">
                                <canvas id="incomeChart"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Stats -->
                    <div class="report-card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-tachometer-alt text-success"></i>
                                Financial Snapshot
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="quick-stats">
                                <div class="stat-item">
                                    <div class="stat-info">
                                        <h4>Net Income</h4>
                                        <div class="stat-value">KSh 45,820</div>
                                    </div>
                                    <div class="stat-icon bg-primary text-white">
                                        <i class="fas fa-wallet"></i>
                                    </div>
                                </div>
                                
                                <div class="stat-item">
                                    <div class="stat-info">
                                        <h4>Tax Paid</h4>
                                        <div class="stat-value">KSh 8,200</div>
                                    </div>
                                    <div class="stat-icon bg-danger text-white">
                                        <i class="fas fa-receipt"></i>
                                    </div>
                                </div>
                                
                                <div class="stat-item">
                                    <div class="stat-info">
                                        <h4>Pension</h4>
                                        <div class="stat-value">KSh 5,480</div>
                                    </div>
                                    <div class="stat-icon bg-info text-white">
                                        <i class="fas fa-retirement"></i>
                                    </div>
                                </div>
                                
                                <div class="stat-item">
                                    <div class="stat-info">
                                        <h4>Insurance</h4>
                                        <div class="stat-value">KSh 2,740</div>
                                    </div>
                                    <div class="stat-icon bg-warning text-white">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                </div>
                                
                                <div class="stat-item">
                                    <div class="stat-info">
                                        <h4>Allowances</h4>
                                        <div class="stat-value">KSh 8,500</div>
                                    </div>
                                    <div class="stat-icon bg-success text-white">
                                        <i class="fas fa-hand-holding-usd"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Reports Actions -->
                <div class="reports-actions">
                    <div class="action-card">
                        <div class="action-icon bg-primary text-white">
                            <i class="fas fa-file-pdf"></i>
                        </div>
                        <div class="action-title">Tax Reports</div>
                        <div class="action-description">Generate and download your tax documents for filing</div>
                        <button class="btn btn-primary btn-sm">
                            <i class="fas fa-download me-1"></i> Download
                        </button>
                    </div>
                    
                    <div class="action-card">
                        <div class="action-icon bg-success text-white">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                        <div class="action-title">Income Analysis</div>
                        <div class="action-description">Detailed breakdown of your income sources and trends</div>
                        <button class="btn btn-success btn-sm">
                            <i class="fas fa-chart-bar me-1"></i> View Report
                        </button>
                    </div>
                    
                    <div class="action-card">
                        <div class="action-icon bg-info text-white">
                            <i class="fas fa-file-invoice"></i>
                        </div>
                        <div class="action-title">Deductions Report</div>
                        <div class="action-description">Comprehensive view of all salary deductions</div>
                        <button class="btn btn-info btn-sm">
                            <i class="fas fa-eye me-1"></i> View Details
                        </button>
                    </div>
                    
                    <div class="action-card">
                        <div class="action-icon bg-warning text-white">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="action-title">Yearly Summary</div>
                        <div class="action-description">Annual financial summary and comparison reports</div>
                        <button class="btn btn-warning btn-sm">
                            <i class="fas fa-download me-1"></i> Generate
                        </button>
                    </div>
                </div>
                
                <!-- Filters -->
                <div class="report-filters">
                    <div class="filter-group">
                        <span class="filter-label">Report Type:</span>
                        <select class="filter-select">
                            <option>All Reports</option>
                            <option>Income Reports</option>
                            <option>Tax Reports</option>
                            <option>Deduction Reports</option>
                            <option>Savings Reports</option>
                        </select>
                    </div>
                    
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
                        <span class="filter-label">Format:</span>
                        <select class="filter-select">
                            <option>PDF</option>
                            <option>Excel</option>
                            <option>CSV</option>
                        </select>
                    </div>
                    
                    <button class="btn btn-primary">
                        <i class="fas fa-filter me-2"></i>Apply Filters
                    </button>
                </div>
                
                <!-- Reports History -->
                <div class="reports-table">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-history text-secondary"></i>
                                Generated Reports
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="history-table">
                                    <thead>
                                        <tr>
                                            <th>Report Name</th>
                                            <th>Type</th>
                                            <th>Period</th>
                                            <th>Generated Date</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>October 2023 Income Report</td>
                                            <td>Income</td>
                                            <td>Oct 2023</td>
                                            <td>28 Oct 2023</td>
                                            <td><span class="badge badge-success">Ready</span></td>
                                            <td>
                                                <div class="table-actions">
                                                    <button class="table-btn table-btn-primary">
                                                        <i class="fas fa-download"></i>
                                                    </button>
                                                    <button class="table-btn table-btn-outline">
                                                        <i class="fas fa-share"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Q3 2023 Tax Summary</td>
                                            <td>Tax</td>
                                            <td>Jul-Sep 2023</td>
                                            <td>15 Oct 2023</td>
                                            <td><span class="badge badge-success">Ready</span></td>
                                            <td>
                                                <div class="table-actions">
                                                    <button class="table-btn table-btn-primary">
                                                        <i class="fas fa-download"></i>
                                                    </button>
                                                    <button class="table-btn table-btn-outline">
                                                        <i class="fas fa-share"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>2023 YTD Deductions</td>
                                            <td>Deductions</td>
                                            <td>Jan-Oct 2023</td>
                                            <td>10 Oct 2023</td>
                                            <td><span class="badge badge-success">Ready</span></td>
                                            <td>
                                                <div class="table-actions">
                                                    <button class="table-btn table-btn-primary">
                                                        <i class="fas fa-download"></i>
                                                    </button>
                                                    <button class="table-btn table-btn-outline">
                                                        <i class="fas fa-share"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>September 2023 Savings Report</td>
                                            <td>Savings</td>
                                            <td>Sep 2023</td>
                                            <td>5 Oct 2023</td>
                                            <td><span class="badge badge-success">Ready</span></td>
                                            <td>
                                                <div class="table-actions">
                                                    <button class="table-btn table-btn-primary">
                                                        <i class="fas fa-download"></i>
                                                    </button>
                                                    <button class="table-btn table-btn-outline">
                                                        <i class="fas fa-share"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>2024 Projected Income</td>
                                            <td>Projection</td>
                                            <td>2024</td>
                                            <td>1 Nov 2023</td>
                                            <td><span class="badge badge-warning">Processing</span></td>
                                            <td>
                                                <div class="table-actions">
                                                    <button class="table-btn table-btn-outline" disabled>
                                                        <i class="fas fa-clock"></i>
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

    <script>
        // Initialize charts
        document.addEventListener('DOMContentLoaded', function() {
            // Income Chart
            const incomeCtx = document.getElementById('incomeChart').getContext('2d');
            const incomeChart = new Chart(incomeCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                    datasets: [{
                        label: 'Net Income',
                        data: [44200, 44800, 45100, 44700, 44900, 45200, 45000, 45250, 45120, 45820, 46250, 46500],
                        borderColor: '#667eea',
                        backgroundColor: 'rgba(102, 126, 234, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
                    }, {
                        label: 'Gross Income',
                        data: [68500, 68800, 69200, 69000, 69100, 69500, 69300, 69600, 69800, 70500, 71000, 71200],
                        borderColor: '#fc5c7d',
                        backgroundColor: 'rgba(252, 92, 125, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: false,
                            ticks: {
                                callback: function(value) {
                                    return 'KSh ' + value.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>

   <script src="script3.js"></script>
</body>
</html>
