<?php
if (isset($_POST['submit'])) {
   
    header("Location: admintable.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Registration - Murang'a Payment System</title>
    <link rel="stylesheet" href="style1.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
</head>
<body>
    <div class="registration-container">
        <div class="registration-card">
            <div class="registration-header">
                <h2><i class="fas fa-user-plus me-2"></i>Employee Registration</h2>
                <p>Murang'a County Workers Payment System</p>
            </div>
            
            <div class="registration-body">
                <form id="employeeRegistrationForm" action="" method="POST"  enctype="multipart/form-data">
                    <!-- Personal Information Section -->
                    <div class="form-section">
                        <h4 class="section-title">
                            <i class="fas fa-user"></i>Personal Information
                        </h4>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="fullName" class="form-label required">Full Name</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text"  name="name" class="form-control" id="fullName" placeholder="Enter your full name" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="phoneNumber" class="form-label required">Phone Number</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                    <input type="tel" class="form-control" name="phonenumber"  id="phoneNumber" placeholder="e.g. 0712 345 678" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label required">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" class="form-control" name="emailaddress"  id="email" placeholder="your.email@example.com" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                  <label for="password" class="form-label required">Password</label>
                                           <div class="input-group">
                                      <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                 <input type="password" class="form-control" name="password" id="password" placeholder="Enter your password" required>
                         </div>
</div>

                            
                            <div class="col-md-6 mb-3">
                                <label for="idNumber" class="form-label required">National ID Number</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                    <input type="text" class="form-control"  name="idno" id="idNumber" placeholder="Enter your ID number" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Employment Details Section -->
                    <div class="form-section">
                        <h4 class="section-title">
                            <i class="fas fa-briefcase"></i>Employment Details
                        </h4>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="registrationNumber" class="form-label required">Employee Registration Number</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-hashtag"></i></span>
                                    <input type="text" class="form-control" name="registration" id="registrationNumber" placeholder="e.g. MUR/EMP/2023/001" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="department" class="form-label required">Department</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-building"></i></span>
                                    <select class="form-select" id="department" name="department" required>
                                        <option value="" selected disabled>Select Department</option>
                                        <option value="health">Health Department</option>
                                        <option value="education">Education Department</option>
                                        <option value="public-works">Public Works</option>
                                        <option value="administration">Administration</option>
                                        <option value="finance">Finance Department</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="position" class="form-label required">Position/Job Title</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user-tie"></i></span>
                                    <input type="text" class="form-control" name="position" id="position" placeholder="Your job title" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="dateOfEmployment" class="form-label required">Date of Employment</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                    <input type="date" class="form-control" name="dates"  id="dateOfEmployment" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Photo Upload Section -->
                    <div class="form-section">
                        <h4 class="section-title">
                            <i class="fas fa-camera"></i>Passport Photo
                        </h4>
                        
                        <div class="row">
                            <div class="col-12">
                                <div class="photo-upload-area" id="photoUploadArea">
                                    <div id="uploadPrompt">
                                        <div class="upload-icon">
                                            <i class="fas fa-cloud-upload-alt"></i>
                                        </div>
                                        <h5>Upload Passport Photo</h5>
                                        <p class="text-muted">Click to browse or drag and drop</p>
                                        <p class="text-muted small">JPG, PNG or GIF (Max. 2MB)</p>
                                    </div>
                                    <img id="photoPreview" class="photo-preview" alt="Preview">
                                </div>
                                <input type="file" id="passportPhoto" name="image" accept="image/*" class="d-none" required>
                            </div>
                        </div>
                        <div class="row mt-3">
    <div class="col-12">
        <label for="none" class="form-label required">Skip Here</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fas fa-user-tie"></i></span>
            <textarea class="form-control"  readonly  id="none" placeholder="Don't write anything here"></textarea>
        </div>
</div>
                    </div>
                    
                    <!-- Terms and Conditions -->
                    <div class="form-section">
                        <div class="terms-check">
                            <input class="form-check-input" type="checkbox" id="agreeTerms" required>
                            <label class="form-check-label terms-text" for="agreeTerms">
                                I agree to the <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">Terms and Conditions</a> and 
                                <a href="#" data-bs-toggle="modal" data-bs-target="#privacyModal">Privacy Policy</a> of the Murang'a County Workers Payment System. 
                                I confirm that all information provided is accurate to the best of my knowledge.
                            </label>
                        </div>
                    </div>
                    
                    
                    <button type="submit" class="btn btn-register fs-6" name="submit">
                        <i class="fas fa-user-plus me-2"></i>Complete Registration
                    </button>
                </form>
      
                 <?php
                if(isset($_POST['submit'])){
                    $name=$_POST['name'];
                    $phone=$_POST['phonenumber'];
                    $email=$_POST['emailaddress'];
                    $password=$_POST['password'];
                    $idnumber=$_POST['idno'];
                    $register=$_POST['registration'];
                    $department=$_POST['department'];
                    $position=$_POST['position'];
                    $dates=$_POST['dates'];
                    $image = $_FILES['image']['name'];         
                    $temp_name = $_FILES['image']['tmp_name']; 
                    $path = "images/" . basename($image);

                    move_uploaded_file($temp_name, $path);

                    $a = mysqli_connect("localhost", "root", "", "salary");

                    $b="INSERT INTO `reg` (`id`, `Name`, `Phone`, `Email`, `Password`, `IdNumber`, `RegNumber`, `Department`, `Position`, `Date`, `Image`) VALUES (NULL, '$name', '$phone', '$email', '$password', '$idnumber', '$register', '$department', '$position', '$dates', '$image')";
                   $c=mysqli_query($a,$b);
                   header("Location:admintable.php");

                    
                }
              
                ?>
                
               
                <div class="login-redirect">
                    <p>Already have an account? 
                        <a href="login.php">
                            <i class="fas fa-sign-in-alt"></i>Login here
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Terms and Conditions Modal -->
    <div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="termsModalLabel">Terms and Conditions</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h6>1. Acceptance of Terms</h6>
                    <p>By registering with the Murang'a County Workers Payment System, you agree to comply with and be bound by these terms and conditions.</p>
                    
                    <h6>2. Data Accuracy</h6>
                    <p>You certify that all information provided during registration is accurate, complete, and current. Providing false information may result in termination of your account and legal action.</p>
                    
                    <h6>3. Privacy and Data Protection</h6>
                    <p>We are committed to protecting your personal information in accordance with the Data Protection Act. Your data will be used solely for payroll processing and official county purposes.</p>
                    
                    <h6>4. Account Security</h6>
                    <p>You are responsible for maintaining the confidentiality of your account credentials and for all activities that occur under your account.</p>
                    
                    <h6>5. System Usage</h6>
                    <p>This system is intended for official county business only. Unauthorized use or access may result in disciplinary action.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Privacy Policy Modal -->
    <div class="modal fade" id="privacyModal" tabindex="-1" aria-labelledby="privacyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="privacyModalLabel">Privacy Policy</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h6>Information We Collect</h6>
                    <p>We collect personal information necessary for payroll processing including your name, contact details, identification numbers, employment details, and banking information.</p>
                    
                    <h6>How We Use Your Information</h6>
                    <p>Your information is used exclusively for payroll administration, tax compliance, benefits administration, and official county communications.</p>
                    
                    <h6>Data Sharing</h6>
                    <p>We do not sell your personal data. We may share information with government agencies as required by law or for payroll-related purposes with financial institutions.</p>
                    
                    <h6>Data Security</h6>
                    <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, or disclosure.</p>
                    
                    <h6>Your Rights</h6>
                    <p>You have the right to access, correct, or delete your personal information, subject to legal and operational requirements.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script1.js"></script>
</body>
</html>         