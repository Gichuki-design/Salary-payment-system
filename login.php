<?php
if(isset($_POST['login'])){
    $idno=$_POST['idnumber'];
    $pass=$_POST['pass'];

     $a = mysqli_connect("localhost", "root", "", "salary");

     if ($idno == "55002215" && $pass == "55002215") {
        session_start();
        $_SESSION['admin_id'] = $idno;
        header("Location: admintable.php");
        exit();
     }
     $f="SELECT * FROM `reg` WHERE IdNumber='$idno' AND Password='$pass'";
     $g=mysqli_query($a,$f);

     $user=mysqli_fetch_assoc($g);

     if($user>0){
        session_start();
           $_SESSION['id'] = $user['id']; 
           $_SESSION['fidno'] = $user['IdNumber'];
           $_SESSION['fpass'] = $user['Password'];
     
        
        header("Location: home.php");
     }
     else{
         echo "<div class='alert alert-danger text-center mt-3' role='alert'>
            Incorrect password or email. Please try again.
          </div>";
     }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Login - Murang'a Payment System</title>
    <link rel="stylesheet" href="style2.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="logo-container">
                    <i class="fas fa-money-check-alt"></i>
                </div>
                <h2>Employee Login</h2>
                <p>Murang'a County Workers Payment System</p>
            </div>
            
            <div class="login-body">
                <form id="employeeLoginForm" action="" method="POST">
                    <!-- ID Number Field -->
                    <div class="mb-3">
                        <label for="idNumber" class="form-label">
                            <i class="fas fa-id-card"></i>National ID Number
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-user"></i>
                            </span>
                            <input type="text" class="form-control"  name="idnumber" id="idNumber" placeholder="Enter your ID number" required>
                        </div>
                    </div>
                    
                    <!-- Password Field -->
                    <div class="mb-3">
                        <label for="password" class="form-label">
                            <i class="fas fa-lock"></i>Password
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-key"></i>
                            </span>
                            <input type="password" class="form-control"  name="pass"  id="password" placeholder="Enter your password" required>
                            <button type="button" class="btn password-toggle" id="togglePassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Options Row -->
                    <div class="options-row">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="rememberMe">
                            <label class="form-check-label" for="rememberMe">
                                Remember me
                            </label>
                        </div>
                        <a href="#" class="forgot-password">
                            Forgot Password?
                        </a>
                    </div>
                    
                    <!-- Login Button -->
                    <button type="submit" class="btn btn-login" name="login">
                        <i class="fas fa-sign-in-alt me-2"></i>Login to Account
                    </button>
                    
                    <!-- Divider -->
                    <div class="divider">
                        <span>New to the system?</span>
                    </div>
                    
                    <!-- Register Redirect -->
                    <div class="register-redirect">
                        <p>Don't have an account yet?</p>
                        <a href="#" class="btn btn-register">
                            <i class="fas fa-user-plus me-2"></i>Create Account
                        </a>
                    </div>
                    
                    <!-- Security Notice -->
                    <div class="security-notice">
                        <p>
                            <i class="fas fa-shield-alt"></i>
                            Secure login protected by encryption
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
     <script src="script2.js"></script>
   
</body>
</html>