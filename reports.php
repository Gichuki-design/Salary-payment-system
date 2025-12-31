<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Financial Reports - Murang'a Payment System</title>
    <link rel="stylesheet" href="style3.css">
    <link rel="stylesheet" href="style12.css">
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
                <a href="admintable.php" class="menu-item">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-users"></i>
                    <span>Employees</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-money-bill-wave"></i>
                    <span>Payroll</span>
                </a>
                <a href="reports.php" class="menu-item active">
                    <i class="fas fa-chart-line"></i>
                    <span>Financial Reports</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-cog"></i>
                    <span>System Settings</span>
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
            
            <!-- Reports Content -->
            <div class="reports-content">
                <!-- Page Header -->
                <div class="page-header">
                    <div class="page-title-section">
                        <h1>Financial Reports & Analytics</h1>
                        <p>Comprehensive financial overview and reporting tools</p>
                    </div>
                    <div class="header-actions">
                        <button class="btn btn-light me-2">
                            <i class="fas fa-download me-2"></i>Export All
                        </button>
                        <button class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Generate Report
                        </button>
                    </div>
                </div>
                
                <!-- Summary Cards -->
                <div class="summary-cards">
                    <div class="summary-card income">
                        <div class="summary-icon income">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="summary-value">KSh 4,892,450</div>
                        <div class="summary-label">Total Revenue</div>
                        <div class="summary-change change-positive">
                            <i class="fas fa-arrow-up"></i> 12.5% vs last month
                        </div>
                    </div>
                    
                    <div class="summary-card expenses">
                        <div class="summary-icon expenses">
                            <i class="fas fa-receipt"></i>
                        </div>
                        <div class="summary-value">KSh 3,567,890</div>
                        <div class="summary-label">Total Expenses</div>
                        <div class="summary-change change-positive">
                            <i class="fas fa-arrow-up"></i> 8.2% vs last month
                        </div>
                    </div>
                    
                    <div class="summary-card profit">
                        <div class="summary-icon profit">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="summary-value">KSh 1,324,560</div>
                        <div class="summary-label">Net Profit</div>
                        <div class="summary-change change-positive">
                            <i class="fas fa-arrow-up"></i> 24.3% vs last month
                        </div>
                    </div>
                    
                    <div class="summary-card balance">
                        <div class="summary-icon balance">
                            <i class="fas fa-piggy-bank"></i>
                        </div>
                        <div class="summary-value">KSh 8,756,340</div>
                        <div class="summary-label">System Balance</div>
                        <div class="summary-change change-positive">
                            <i class="fas fa-arrow-up"></i> 5.7% vs last month
                        </div>
                    </div>
                </div>
                
                <!-- Financial Overview -->
                <div class="financial-overview">
                    <div class="overview-card">
                        <div class="overview-header">
                            <h3 class="overview-title">Cash Flow</h3>
                            <span class="overview-value change-positive">+KSh 456,780</span>
                        </div>
                        <div class="chart-container">
                            <canvas id="cashFlowChart"></canvas>
                        </div>
                    </div>
                    
                    <div class="overview-card">
                        <div class="overview-header">
                            <h3 class="overview-title">Profit & Loss</h3>
                            <span class="overview-value change-positive">+24.3%</span>
                        </div>
                        <div class="chart-container">
                            <canvas id="profitLossChart"></canvas>
                        </div>
                    </div>
                </div>
                
                <!-- Reports Grid -->
                <div class="reports-grid">
                    <!-- Income vs Expenses Chart -->
                    <div class="report-card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-chart-bar text-primary"></i>
                                Income vs Expenses - 2023
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="chart-container">
                                <canvas id="incomeExpensesChart"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Stats -->
                    <div class="report-card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-tachometer-alt text-success"></i>
                                Financial Health
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="quick-stats">
                                <div class="stat-item">
                                    <div class="stat-info">
                                        <h4>Operating Margin</h4>
                                        <div class="stat-value">27.1%</div>
                                    </div>
                                    <div class="stat-icon bg-success">
                                        <i class="fas fa-percentage"></i>
                                    </div>
                                </div>
                                
                                <div class="stat-item">
                                    <div class="stat-info">
                                        <h4>Current Ratio</h4>
                                        <div class="stat-value">2.4</div>
                                    </div>
                                    <div class="stat-icon bg-info">
                                        <i class="fas fa-balance-scale"></i>
                                    </div>
                                </div>
                                
                                <div class="stat-item">
                                    <div class="stat-info">
                                        <h4>Debt to Equity</h4>
                                        <div class="stat-value">0.3</div>
                                    </div>
                                    <div class="stat-icon bg-warning">
                                        <i class="fas fa-hand-holding-usd"></i>
                                    </div>
                                </div>
                                
                                <div class="stat-item">
                                    <div class="stat-info">
                                        <h4>ROI</h4>
                                        <div class="stat-value">18.5%</div>
                                    </div>
                                    <div class="stat-icon bg-primary">
                                        <i class="fas fa-chart-pie"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Reports Actions -->
                <div class="reports-actions">
                    <div class="action-card">
                        <div class="action-icon bg-primary">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                        <div class="action-title">Profit & Loss Report</div>
                        <div class="action-description">Detailed P&L statement with expense breakdown</div>
                        <button class="btn btn-primary btn-sm">
                            <i class="fas fa-download me-1"></i> Generate
                        </button>
                    </div>
                    
                    <div class="action-card">
                        <div class="action-icon bg-success">
                            <i class="fas fa-money-check"></i>
                        </div>
                        <div class="action-title">Cash Flow Report</div>
                        <div class="action-description">Cash inflow and outflow analysis</div>
                        <button class="btn btn-success btn-sm">
                            <i class="fas fa-download me-1"></i> Generate
                        </button>
                    </div>
                    
                    <div class="action-card">
                        <div class="action-icon bg-info">
                            <i class="fas fa-balance-scale"></i>
                        </div>
                        <div class="action-title">Balance Sheet</div>
                        <div class="action-description">Assets, liabilities and equity statement</div>
                        <button class="btn btn-info btn-sm">
                            <i class="fas fa-download me-1"></i> Generate
                        </button>
                    </div>
                    
                    <div class="action-card">
                        <div class="action-icon bg-warning">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                        <div class="action-title">Tax Reports</div>
                        <div class="action-description">Tax compliance and filing documents</div>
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
                            <option>Profit & Loss</option>
                            <option>Cash Flow</option>
                            <option>Balance Sheet</option>
                            <option>Tax Reports</option>
                            <option>Budget vs Actual</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <span class="filter-label">Period:</span>
                        <select class="filter-select">
                            <option>Last 30 Days</option>
                            <option>Last 90 Days</option>
                            <option>Year to Date</option>
                            <option>Last Year</option>
                            <option>Custom Range</option>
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
                                Recent Financial Reports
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
                                            <td>Q3 2023 Profit & Loss</td>
                                            <td>P&L Statement</td>
                                            <td>Jul-Sep 2023</td>
                                            <td>15 Oct 2023</td>
                                            <td><span class="badge badge-success">Completed</span></td>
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
                                            <td>October 2023 Cash Flow</td>
                                            <td>Cash Flow</td>
                                            <td>Oct 2023</td>
                                            <td>5 Nov 2023</td>
                                            <td><span class="badge badge-success">Completed</span></td>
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
                                            <td>2023 YTD Balance Sheet</td>
                                            <td>Balance Sheet</td>
                                            <td>Jan-Oct 2023</td>
                                            <td>1 Nov 2023</td>
                                            <td><span class="badge badge-success">Completed</span></td>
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
                                            <td>Q4 2023 Tax Projection</td>
                                            <td>Tax Report</td>
                                            <td>Oct-Dec 2023</td>
                                            <td>28 Oct 2023</td>
                                            <td><span class="badge badge-warning">In Progress</span></td>
                                            <td>
                                                <div class="table-actions">
                                                    <button class="table-btn table-btn-outline" disabled>
                                                        <i class="fas fa-clock"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>2024 Budget Forecast</td>
                                            <td>Budget Report</td>
                                            <td>2024</td>
                                            <td>25 Oct 2023</td>
                                            <td><span class="badge badge-success">Completed</span></td>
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
            // Income vs Expenses Chart
            const incomeExpensesCtx = document.getElementById('incomeExpensesChart').getContext('2d');
            const incomeExpensesChart = new Chart(incomeExpensesCtx, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                    datasets: [{
                        label: 'Income',
                        data: [385000, 402000, 418000, 435000, 452000, 468000, 445000, 462000, 478000, 489245, 502000, 515000],
                        backgroundColor: '#28a745',
                        borderColor: '#28a745',
                        borderWidth: 1
                    }, {
                        label: 'Expenses',
                        data: [298000, 312000, 325000, 338000, 352000, 365000, 342000, 355000, 368000, 356789, 372000, 385000],
                        backgroundColor: '#dc3545',
                        borderColor: '#dc3545',
                        borderWidth: 1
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
                            intersect: false,
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': KSh ' + context.raw.toLocaleString();
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'KSh ' + (value / 1000) + 'K';
                                }
                            }
                        }
                    }
                }
            });

            // Cash Flow Chart
            const cashFlowCtx = document.getElementById('cashFlowChart').getContext('2d');
            const cashFlowChart = new Chart(cashFlowCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct'],
                    datasets: [{
                        label: 'Cash Flow',
                        data: [125000, 118000, 135000, 142000, 138000, 156000, 148000, 162000, 158000, 175000],
                        borderColor: '#667eea',
                        backgroundColor: 'rgba(102, 126, 234, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: false,
                            ticks: {
                                callback: function(value) {
                                    return 'KSh ' + (value / 1000) + 'K';
                                }
                            }
                        }
                    }
                }
            });

            // Profit & Loss Chart
            const profitLossCtx = document.getElementById('profitLossChart').getContext('2d');
            const profitLossChart = new Chart(profitLossCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Net Profit', 'Operating Expenses', 'Taxes'],
                    datasets: [{
                        data: [1324560, 2254330, 456780],
                        backgroundColor: [
                            '#28a745',
                            '#dc3545',
                            '#ffc107'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.label + ': KSh ' + context.raw.toLocaleString();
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