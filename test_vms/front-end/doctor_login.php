<?php
session_start();
include "db_connect.php";

if (!isset($_GET['id'])) {
    header("Location: doctor_portal.php");
    exit();
}

$doctor_id = mysqli_real_escape_string($conn, $_GET['id']);
$res = mysqli_query($conn, "SELECT * FROM doctors WHERE id = '$doctor_id'");
$doctor = mysqli_fetch_assoc($res);

if (!$doctor) {
    header("Location: doctor_portal.php");
    exit();
}

// Photo & Name Helpers
$docName = $doctor['doctor_name'];
$displayName = (stripos($docName, 'Dr.') === 0 || stripos($docName, 'DR') === 0) ? $docName : 'Dr. ' . $docName;

$photoPath = $doctor['photo'];
if (empty($photoPath)) {
    $photoUrl = 'https://ui-avatars.com/api/?name=' . urlencode($docName) . '&background=random';
} elseif (strpos($photoPath, 'http') === 0) {
    $photoUrl = $photoPath;
} else {
    $photoUrl = 'images/' . $photoPath;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Doctor Login | <?php echo htmlspecialchars($displayName); ?></title>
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
            
            <div class="auth-image" style="background-image: url('<?php echo $photoUrl; ?>');"></div>
            
            <div class="auth-banner">
                <div style="display: inline-flex; align-items: center; gap: 0.5rem; font-weight: 600; margin-bottom: 1.5rem; opacity: 0.9;">
                    <i class="fa-solid fa-user-doctor"></i>
                    <span style="letter-spacing:-0.5px; font-size: 1.125rem;">Specialist Profile</span>
                </div>
                
                <h1><?php echo htmlspecialchars($displayName); ?></h1>
                
                <p><?php echo htmlspecialchars($doctor['specialization']); ?> Specialist. Access your customized patient workspace and clinical schedule.</p>
            </div>
        </div>

        <!-- RIGHT PANEL (Form) -->
        <div class="auth-right">
            <div class="auth-form-container animate-fade-in">

                <div class="auth-header" style="text-align: center;">
                    <img src="<?php echo $photoUrl; ?>" 
                         style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; margin: 0 auto 1.5rem; border: 3px solid white; box-shadow: var(--shadow-sm);">
                    <h2>Profile Access</h2>
                    <p>Enter your profile credentials to log in.</p>
                </div>

                <?php if(isset($_SESSION['error'])): ?>
                    <div class="auth-alert">
                        <i class="fa-solid fa-circle-exclamation"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>

                <form action="doctor_login_backend.php" method="POST">
                    <input type="hidden" name="doctor_id" value="<?php echo $doctor['id']; ?>">
                    
                    <div class="floating-group">
                        <input type="text" name="login_id" id="login_id" class="floating-input" placeholder=" " required>
                        <label for="login_id" class="floating-label">Login ID</label>
                    </div>

                    <div class="floating-group">
                        <input type="password" name="password" id="password" class="floating-input" placeholder=" " required>
                        <label for="password" class="floating-label">Password</label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-full animate-slide-up">
                        Access Dashboard <i class="fa-solid fa-chevron-right" style="margin-left: 0.5rem;"></i>
                    </button>
                    
                </form>

                <div style="margin-top: 2rem; text-align: center;">
                    <a href="doctor_portal.php" style="color: var(--text-muted); font-weight: 600; font-size: 0.875rem;">
                        <i class="fa-solid fa-arrow-left"></i> Back to Portal
                    </a>
                </div>
                
            </div>
            
            <div style="position: absolute; bottom: 1.5rem; width: 100%; text-align: center; font-size: 0.7rem; font-weight: 600; color: var(--text-muted);">
                Hospital Specialist Management System &copy; 2026
            </div>
        </div>
        
    </div>

</body>
</html>
