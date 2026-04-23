<!DOCTYPE html>
<html lang="en">
<head>
    <title>Patient Portal | CityCare</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="modern_style.css">
    <style>
        .portal-bg {
            background-color: var(--bg-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        .portal-card {
            background: var(--bg-surface);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-lg);
            width: 100%;
            max-width: 900px;
            padding: 4rem;
            position: relative;
            z-index: 10;
        }
    </style>
</head>
<body class="portal-bg">

    <!-- Decorative Blobs -->
    <div class="bg-blob blob-1"></div>
    <div class="bg-blob blob-2"></div>
    <div class="bg-blob blob-3"></div>

    <div class="portal-card animate-slide-up">
        
        <div style="text-align: center; margin-bottom: 3rem;">
            <div style="width: 80px; height: 80px; background: var(--primary-light); color: var(--primary); font-size: 2.5rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                <i class="fa-regular fa-user"></i>
            </div>
            <h1 style="font-size: 2.5rem; color: var(--text-heading); margin-bottom: 0.5rem;">Patient Portal</h1>
            <p style="color: var(--text-muted); font-size: 1.1rem;">Manage your appointments and explore our facilities.</p>
        </div>

        <div class="grid grid-3" style="margin-bottom: 3rem;">
            
            <a href="book_appointment.php" class="feature-card text-center" style="display: block; text-decoration: none;">
                <div class="icon-box icon-blue" style="margin: 0 auto 1.5rem;"><i class="fa-solid fa-calendar-plus"></i></div>
                <h3 style="margin-bottom: 0.5rem; font-size: 1.1rem;">Book Appointment</h3>
                <p style="font-size: 0.8rem; color: var(--text-muted);">Schedule a consultation with our experts.</p>
            </a>

            <a href="view_doctors.php" class="feature-card text-center" style="display: block; text-decoration: none;">
                <div class="icon-box icon-emerald" style="margin: 0 auto 1.5rem;"><i class="fa-solid fa-user-doctor"></i></div>
                <h3 style="margin-bottom: 0.5rem; font-size: 1.1rem;">View Doctors</h3>
                <p style="font-size: 0.8rem; color: var(--text-muted);">Browse our roster of specialized doctors.</p>
            </a>

            <a href="hospital_info.php" class="feature-card text-center" style="display: block; text-decoration: none;">
                <div class="icon-box icon-purple" style="margin: 0 auto 1.5rem;"><i class="fa-solid fa-circle-info"></i></div>
                <h3 style="margin-bottom: 0.5rem; font-size: 1.1rem;">Hospital Info</h3>
                <p style="font-size: 0.8rem; color: var(--text-muted);">Learn about our facilities & departments.</p>
            </a>

        </div>

        <div style="text-align: center;">
            <a href="index.php" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Return to Homepage</a>
        </div>

    </div>

</body>
</html>