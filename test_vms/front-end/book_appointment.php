<?php
include "db_connect.php";
$selectedDoctor = "";
if(isset($_GET['doctor'])){
    $selectedDoctor = $_GET['doctor'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Book Appointment | CityCare</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="modern_style.css">
</head>
<body>

<div class="auth-wrapper">
    <!-- LEFT PANEL -->
    <div class="auth-left">
        <div style="position: absolute; top: 2rem; left: 2rem; color: white; font-weight: 800; font-size: 1.25rem; display: flex; align-items: center; gap: 0.5rem; z-index: 10;">
            <i class="fa-solid fa-hospital"></i> CityCare
        </div>
        
        <div class="auth-image" style="background-image: url('https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=1200&q=80');"></div>
        
        <div class="auth-banner">
            <div style="display: inline-flex; align-items: center; gap: 0.5rem; font-weight: 600; margin-bottom: 1.5rem; opacity: 0.9;">
                <i class="fa-solid fa-calendar-check"></i>
                <span style="letter-spacing:-0.5px; font-size: 1.125rem;">Patient Portal</span>
            </div>
            <h1>Schedule Your Visit</h1>
            <p>Book a direct consultation with our world-class medical specialists. Skip the queues and secure your preferred time instantly.</p>
        </div>
    </div>

    <!-- RIGHT PANEL Form -->
    <div class="auth-right">
        <div class="auth-form-container animate-fade-in">
            <div class="auth-header">
                <h2>Book Appointment</h2>
                <p>Fill in your details to secure an appointment.</p>
            </div>

            <form action="save_appointment.php" method="POST">
                
                <div class="floating-group">
                    <input type="text" name="patient_name" id="patient_name" class="floating-input" placeholder=" " required 
                           pattern="^[a-zA-Z\s]+$" title="Only letters and spaces allowed"
                           oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')">
                    <label for="patient_name" class="floating-label">Full Name</label>
                </div>

                <div class="floating-group">
                    <input type="text" name="phone" id="phone" class="floating-input" placeholder=" " required 
                           pattern="^[0-9]{10}$" maxlength="10" title="Phone number must be exactly 10 digits"
                           oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                    <label for="phone" class="floating-label">Phone Number (10 Digits)</label>
                </div>

                <div class="floating-group">
                    <label style="position: absolute; top: -8px; left: 1rem; font-size: 0.75rem; color: var(--primary); font-weight: 600; background: var(--bg-surface); padding: 0 4px; z-index: 10;">Select Doctor</label>
                    <select name="doctor" class="floating-input" style="padding: 1rem;" required>
                        <option value="">-- Choose a Specialist --</option>
                        <option value="DR Arya" <?php if($selectedDoctor=="DR Arya") echo "selected"; ?>>Dr. Arya (Pediatrics)</option>
                        <option value="DR Rahul" <?php if($selectedDoctor=="DR Rahul") echo "selected"; ?>>Dr. Rahul (Cardiology)</option>
                        <option value="DR Suresh" <?php if($selectedDoctor=="DR Suresh") echo "selected"; ?>>Dr. Suresh (Orthopedics)</option>
                        <option value="DR Rhea" <?php if($selectedDoctor=="DR Rhea") echo "selected"; ?>>Dr. Rhea (Neurology)</option>
                    </select>
                </div>

                <div class="floating-group">
                    <label style="position: absolute; top: -8px; left: 1rem; font-size: 0.75rem; color: var(--primary); font-weight: 600; background: var(--bg-surface); padding: 0 4px; z-index: 10;">Appointment Date</label>
                    <input type="date" name="appointment_date" class="floating-input" style="padding: 1rem;" required>
                </div>

                <button type="submit" class="btn btn-primary btn-full animate-slide-up" style="margin-top: 1rem;">
                    Confirm Booking <i class="fa-solid fa-arrow-right"></i>
                </button>
                
            </form>

            <div style="margin-top: 2rem; text-align: center;">
                <a href="user_panel.php" style="color: var(--text-muted); font-weight: 600; font-size: 0.875rem;">
                    <i class="fa-solid fa-arrow-left"></i> Back to Patient Portal
                </a>
            </div>
            
        </div>
    </div>
</div>

</body>
</html>
