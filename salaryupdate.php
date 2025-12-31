
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salary Approval - Murang'a Payment System</title>
    <link rel="stylesheet" href="style6.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
</head>
<body>
    <div class="finance-form-container">
        <div class="finance-form-card">
            <div class="form-header">
                <div class="header-icon">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>
                <h2>Salary Approval Form</h2>
                <p>Murang'a County Workers Payment System</p>
            </div>
            
            <div class="form-body">
                <form id="salaryApprovalForm" action="#" method="POST">
                    <!-- Salary Information Section -->
                    <div class="mb-4">
                        <h3 class="section-title">
                            <i class="fas fa-money-bill-wave"></i>Salary Information
                        </h3>
                        
                        <div class="salary-summary">
                            <div class="summary-row">
                                <span>Basic Salary:</span>
                                <span class="amount-positive">KSh 60,000</span>
                            </div>
                            <div class="summary-row">
                                <span>Total Allowances:</span>
                                <span class="amount-positive">KSh 28,000</span>
                            </div>
                            <div class="summary-row">
                                <span>Total Deductions:</span>
                                <span class="amount-negative">KSh 14,680</span>
                            </div>
                            <div class="summary-row summary-total">
                                <span>Calculated Net Salary:</span>
                                <span class="amount-positive">KSh 73,320</span>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="expenses" class="form-label">
                                    <i class="fas fa-receipt me-1"></i>Expense Claims
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">KSh</span>
                                    <input type="number" class="form-control" id="expenses" name="expenses" placeholder="0.00"   min="10" step="0.01">
                                </div>
                                <div class="form-text">Total approved expenses for reimbursement</div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="deductions" class="form-label">
                                    <i class="fas fa-minus-circle me-1"></i>Additional Deductions
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">KSh</span>
                                    <input type="number" class="form-control" id="deductions" name="deductions" placeholder="0.00" min="0" step="0.01">
                                </div>
                                <div class="form-text">Any additional deductions (loans, advances, etc.)</div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-8 mx-auto">
                                <label for="netSalary" class="form-label required-field">
                                    <i class="fas fa-calculator me-1"></i>Final Net Salary
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">KSh</span>
                                    <input type="number" class="form-control" id="netSalary" name="netsalary" placeholder="0.00" min="0" step="0.01" required>
                                </div>
                                <div class="form-text text-center">Enter the final net salary amount after all adjustments</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Approval Status Section -->
                    <div class="mb-4">
                        <h3 class="section-title">
                            <i class="fas fa-clipboard-check"></i>Approval Status
                        </h3>
                        
                        <div class="row">
                            <div class="col-md-8 mx-auto">
                                <div class="status-select">
                                    <label for="salaryStatus" class="form-label required-field">Salary Status</label>
                                    <div class="position-relative">
                                        <i class="fas fa-clock status-icon status-pending"></i>
                                        <select class="form-select" id="salaryStatus" name="salarystatus" required>
                                            <option value="" selected disabled>Select approval status</option>
                                            <option value="pending">Pending</option>
                                            <option value="approved">Approved</option>
                                            <option value="rejected">Rejected </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Comments Section -->
                    <div class="mb-4">
                        <h3 class="section-title">
                            <i class="fas fa-comment-dots"></i>Comments & Notes
                        </h3>
                        
                        <div class="row">
                            <div class="col-12">
                                <label for="comments" class="form-label">   Message to the worker</label>
                                <textarea class="form-control" id="comments" name="comments" rows="4" placeholder="write any message or notes regarding this salary approval..."></textarea>
                                <div class="form-text">This field is required if rejecting the salary</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                
<div class="form-actions">
  <div class="row justify-content-center">
    <div class="col-auto">
      <button type="submit" name="update" class="btn btn-submit btn-finance ms-6 mx-5" >
        <i class="fas fa-paper-plane me-2"></i>Submit Approval
      </button>
    </div>
  </div>
</div>

                </form>

                <?php
                if(isset($_POST['update'])){
                    $expenses=$_POST['expenses'];
                    $deductions=$_POST['deductions'];
                    $_POST['netsalary'];
                    $approve=$_POST['salarystatus'];
                    $comments=$_POST['comments'];
                    

                    $a = mysqli_connect("localhost", "root", "", "salary");

                    
                    if (isset($_GET['id'])) {
                     $employee_id = $_GET['id'];
                           }
                    $b="INSERT INTO `updates` (`id`, `Expenses`, `Deductions`, `Net`, `Approvals`, `Comments`, `employee_id`) VALUES (NULL, '$expenses', '$deductions', '$net', '$approve', '$comments', '$employee_id')";
                        if (mysqli_query($a, $b)) {
        echo "<script>alert('Salary updated successfully!'); window.location='admintable.php';</script>";
    }

                    $c=mysqli_query($a,$b);

                }
                ?>
            </div>
        </div>
    </div>
    <script>
document.getElementById('expenses').addEventListener('input', calculateNet);
document.getElementById('deductions').addEventListener('input', calculateNet);

function calculateNet() {
  const baseSalary = 70000;
  const expenses = parseFloat(document.getElementById('expenses').value) || 0;
  const deductions = parseFloat(document.getElementById('deductions').value) || 0;
  const net = baseSalary - expenses - deductions;
  document.getElementById('netSalary').value = net;
}
</script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>