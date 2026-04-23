<?php
session_start();

if($_SERVER["REQUEST_METHOD"] == "POST"){

$username = $_POST['username'];
$password = $_POST['password'];

$admin_user = "admin";
$admin_pass = "Admin@123";

if($username == $admin_user && $password == $admin_pass){

$_SESSION['admin_logged_in'] = true;
header("Location: admin_dashboard.php");
exit();

}else{
$error = "Invalid Login Credentials";
}

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login | MediLink</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="modern_style.css">
</head>
<body>

    <div class="auth-wrapper">
        
        <!-- LEFT PANEL -->
        <div class="auth-left">
            <div style="position: absolute; top: 2rem; left: 2rem; color: white; font-weight: 800; font-size: 1.25rem; display: flex; align-items: center; gap: 0.5rem; z-index: 10;">
                <i class="fa-solid fa-heart-pulse" style="font-size: 1.8rem;"></i> MediLink
            </div>
            
            <div class="auth-image" style="background-image: url('https://images.unsplash.com/photo-1579684385127-1ef15d508118?w=1200&q=80');"></div>
            
            <div class="auth-banner">
                <div style="display: inline-flex; align-items: center; gap: 0.5rem; font-weight: 600; margin-bottom: 1.5rem; opacity: 0.9;">
                    <i class="fa-solid fa-user-shield"></i>
                    <span style="letter-spacing:-0.5px; font-size: 1.125rem;">MediLink Admin</span>
                </div>
                
                <h1>Secure Administrative Access</h1>
                
                <p>Centralized platform for comprehensive hospital management. Track patients, manage doctors, and monitor real-time appointments.</p>
            </div>
        </div>

        <!-- RIGHT PANEL (Form) -->
        <div class="auth-right">
            <div class="auth-form-container animate-fade-in">

                <div class="auth-header">
                    <h2>Admin Login</h2>
                    <p>Enter your credentials to access the dashboard.</p>
                </div>

                <?php if(isset($_GET['error'])): ?>
                    <div class="auth-alert">
                        <i class="fa-solid fa-circle-exclamation"></i> Invalid Username or Password
                    </div>
                <?php endif; ?>
                
                <?php if(isset($error)): ?>
                    <div class="auth-alert">
                        <i class="fa-solid fa-circle-exclamation"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form action="admin_login_backend.php" method="POST">
                    
                    <div class="floating-group">
                        <input type="text" name="username" id="username" class="floating-input" placeholder=" " required>
                        <label for="username" class="floating-label">Username</label>
                    </div>

                    <div class="floating-group">
                        <input type="password" name="password" id="password" class="floating-input" placeholder=" " required>
                        <label for="password" class="floating-label">Password</label>
                    </div>
                    
                    <div style="display: flex; align-items: center; justify-content: space-between; font-size: 0.875rem; margin-bottom: 1.5rem;">
                        <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; color: var(--text-muted); font-weight: 500;">
                            <input type="checkbox" style="width: 1rem; height: 1rem;">
                            Remember me
                        </label>
                        <a href="#" style="color: var(--primary); font-weight: 600;">Forgot Password?</a>
                    </div>

                    <button type="submit" class="btn btn-primary btn-full animate-slide-up">
                        Sign In <i class="fa-solid fa-arrow-right-to-bracket"></i>
                    </button>
                    
                </form>

                <div style="margin-top: 2rem; text-align: center;">
                    <a href="index.php" style="color: var(--text-muted); font-weight: 600; font-size: 0.875rem;">
                        <i class="fa-solid fa-arrow-left"></i> Back to Home
                    </a>
                </div>
                
            </div>
            
            <div style="position: absolute; bottom: 1.5rem; width: 100%; text-align: center; font-size: 0.7rem; font-weight: 600; color: var(--text-muted);">
                Hospital Visitor Management System &copy; 2026
            </div>
        </div>
        
    </div>

</body>
</html>
