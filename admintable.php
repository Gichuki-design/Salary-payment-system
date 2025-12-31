

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Profile - Murang'a Payment System</title>
    <link rel="stylesheet" href="style5.css">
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
                <a href="admintable.php" class="menu-item active">
                    <i class="fas fa-user-circle"></i>
                    <span>Employees</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-money-bill-wave"></i>
                    <span>payroll</span>
                    <span class="badge">New</span>
                </a>
                
                
                <a href="reports.php" class="menu-item">
                    <i class="fas fa-chart-line"></i>
                    <span>Financial Reports</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-cog"></i>
                    <span> System Settings</span>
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
                    <h1>Employee Management</h1>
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
                            <div class="user-role">System Administrator</div>
                        </div>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
            </div>
            
            <!-- Profile Content -->
            <div class="profile-content">
                <div class="profile-header">
                    <div class="profile-title">
                        <h2>Employee Records</h2>
                        <p>Manage all employee information and profiles</p>
                    </div>
                    
                    <div class="profile-actions">
                        <button class="btn btn-outline-custom">
                            <i class="fas fa-download me-2"></i>Export Data
                        </button>
                        <button class="btn btn-primary-custom" onclick="window.location.href='register.php'">
                            <i class="fas fa-user-plus me-2"></i>Add Employee
                        </button>
                    </div>
                </div>
                
                <!-- Table Section -->
                <div class="table-section">
                    <div class="table-header">
                        <h3 class="table-title">
                            <i class="fas fa-users text-primary"></i>
                            All Employees
                        </h3>
                        
                        <div class="table-controls">
                            <div class="search-box">
                                <i class="fas fa-search search-icon"></i>
                                <input type="text" id="searchInput" placeholder="Search employees...">
                            </div>
                            
                            <select class="filter-select" id="departmentFilter">
                                <option value="">All Departments</option>
                                <option value="Finance">Finance</option>
                                <option value="Health">Health</option>
                                <option value="Education">Education</option>
                                <option value="Public Works">Public Works</option>
                                <option value="Administration">Administration</option>
                            </select>
                            
                            <select class="filter-select" id="statusFilter">
                                <option value="">All Status</option>
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="employee-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    
                                    <th>Reg Number</th>
                                    <th>Department</th>
                                    <th>Position</th>
                                    <th>Date Joined</th>
                                    <th>Status</th>                      
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="tableBody">
                                <?php
                      $a = mysqli_connect("localhost", "root", "", "salary");
                      $b="SELECT 
  reg.id,
  reg.Name,
  reg.Phone,
  reg.Email,
  reg.Password,
  reg.IdNumber,
  reg.RegNumber,
  reg.Department,
  reg.Position,
  reg.Date,
  updates.Expenses,
  updates.Deductions,
  updates.Net,
  updates.Approvals,
  updates.Comments
FROM reg
LEFT JOIN updates ON reg.id = updates.employee_id
ORDER BY reg.id ASC";
                         $c=mysqli_query($a,$b);
                                while($fetch=mysqli_fetch_array($c)){
                                    ?>               
                                 <tr>
                                    <td><?=$fetch[0]?></td>
                                    
                                    <td><?=$fetch[1]?></td>
                                    <td>0<?=$fetch[2]?></td>
                                    <td><?=$fetch[3]?></td>
                                    
                                    <td><?=$fetch[6]?></td>
                                    <td><?=$fetch[7]?></td>
                                    <td><?=$fetch[8]?></td>
                                    <td><?=$fetch[9]?></td>
                                    <td><?= $fetch[13] ? $fetch[13] : 'Pending'; ?></td>

                                    <td>
  <a href="salaryupdate.php?id=<?= $fetch[0] ?>"  
     onclick="this.style.backgroundColor = '#ffc107'; this.style.color = 'black'; this.textContent = 'Updated'; return true;"
     style="background-color: #28a745; color: white; padding: 6px 12px; 
            border-radius: 5px; text-decoration: none; font-weight: bold;">
     Update
  </a>
</td>



                                    <?php
                                     }
                                     ?>
                                 </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="table-footer">
                        <div class="pagination-info">
                            Showing 1 to 10 of 45 entries
                        </div>
                        
                        <ul class="pagination">
                            <li class="page-item disabled">
                                <a class="page-link" href="#">Previous</a>
                            </li>
                            <li class="page-item active">
                                <a class="page-link" href="#">1</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="#">2</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="#">3</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="#">4</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="#">5</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="#">Next</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
<script src="script4.js"></script>
  
</body>
</html>