<?php
session_start();
if (!isset($_SESSION['doctor_gate_passed'])) {
    header("Location: doctor_gate.php");
    exit();
}
include "db_connect.php";
$result = mysqli_query($conn, "SELECT * FROM doctors");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Doctor Portal | CityCare</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="modern_style.css">
</head>
<body class="dashboard-layout" style="background: var(--bg-main);">

    <div class="bg-blob blob-1"></div>
    <div class="bg-blob blob-3"></div>

    <main class="main-area" style="margin-left: 0; width: 100%; padding: 2rem;">
        <header class="top-header animate-fade-in" style="background: rgba(255,255,255,0.7); backdrop-filter: blur(15px); border-radius: var(--radius-lg); margin-bottom: 2rem; padding: 1.5rem 2rem;">
            <div>
                <h1 class="header-title">Doctor Portal</h1>
                <div class="header-subtitle">Select your profile to access your dashboard</div>
            </div>
            <a href="index.php" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Back to Home</a>
        </header>

        <div class="dashboard-content animate-slide-up">
            <div class="grid grid-3">
                <?php while($row = mysqli_fetch_assoc($result)) { 
                    $docName = $row['doctor_name'];
                    // Avoid Dr. DR duplication
                    $displayName = (stripos($docName, 'Dr.') === 0 || stripos($docName, 'DR') === 0) ? $docName : 'Dr. ' . $docName;
                    
                    // Handle Photo URL
                    $photoPath = $row['photo'];
                    if (empty($photoPath)) {
                        $photoUrl = 'https://ui-avatars.com/api/?name=' . urlencode($docName) . '&background=random';
                    } elseif (strpos($photoPath, 'http') === 0) {
                        $photoUrl = $photoPath;
                    } else {
                        $photoUrl = 'images/' . $photoPath;
                    }
                ?>
                    <div class="feature-card" style="text-align: center; padding: 2rem; display: flex; flex-direction: column; align-items: center; justify-content: space-between;">
                        <div style="position: relative; margin-bottom: 1.5rem;">
                            <img src="<?php echo $photoUrl; ?>" 
                                 style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid white; box-shadow: var(--shadow-md);">
                            <span style="position: absolute; bottom: 5px; right: 5px; width: 20px; height: 20px; background: #10b981; border: 3px solid white; border-radius: 50%;"></span>
                        </div>

                        <h3 style="font-size: 1.25rem; color: var(--text-heading); margin-bottom: 0.25rem;">
                            <?php echo htmlspecialchars($displayName); ?>
                        </h3>
                        <p style="color: var(--primary); font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 1rem;">
                            <?php echo htmlspecialchars($row['specialization']); ?>
                        </p>
                        
                        <div style="width: 100%; padding: 1rem; background: var(--bg-main); border-radius: var(--radius-md); margin-bottom: 1.5rem;">
                            <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 4px;">Timing</div>
                            <div style="font-size: 0.85rem; font-weight: 600; color: var(--text-heading);"><i class="fa-regular fa-clock"></i> <?php echo htmlspecialchars($row['timing']); ?></div>
                        </div>

                        <a href="doctor_login.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-full" style="padding: 0.8rem;">
                            <i class="fa-solid fa-right-to-bracket"></i> Select Profile
                        </a>
                    </div>
                <?php } ?>
            </div>
        </div>
    </main>

</body>
</html>
