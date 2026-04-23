<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Visitor Entry | MediLink</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="modern_style.css">
</head>
<body>

    <div class="auth-wrapper">
        
        <!-- LEFT PANEL (Image + Banner) -->
        <div class="auth-left">
            <div style="position: absolute; top: 2rem; left: 2rem; color: white; font-weight: 800; font-size: 1.25rem; display: flex; align-items: center; gap: 0.5rem; z-index: 10;">
                <i class="fa-solid fa-heart-pulse" style="font-size: 1.8rem;"></i> MediLink
            </div>
            
            <div class="auth-image" style="background-image: url('https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?w=1200&q=80');"></div>
            
            <div class="auth-banner">
                <div style="display: inline-flex; align-items: center; gap: 0.5rem; font-weight: 600; margin-bottom: 1.5rem; opacity: 0.9;">
                    <i class="fa-solid fa-heart-pulse"></i>
                    <span style="letter-spacing:-0.5px; font-size: 1.125rem;">MediLink Platform</span>
                </div>
                
                <h1>Welcome to<br>MediLink Hospital System</h1>
                
                <p>A completely streamlined hospital management system providing centralized, secure, and intuitive check-ins for all visitors and patients.</p>
            </div>
        </div>

        <!-- RIGHT PANEL (Form) -->
        <div class="auth-right">
            <div class="auth-form-container animate-fade-in">

                <div class="auth-header">
                    <h2>Visitor Entry</h2>
                    <p>Register your visit securely before entering.</p>
                </div>

                <form action="save.php" method="POST">
                    
                    <div class="floating-group">
                        <input type="text" name="visitor_name" id="visitor_name" class="floating-input" placeholder=" " required pattern="^[a-zA-Z\s]+$" title="Only letters and spaces allowed">
                        <label for="visitor_name" class="floating-label">Full Name</label>
                    </div>

                    <div class="floating-group">
                        <input type="text" name="phone_number" id="phone_number" class="floating-input" placeholder=" " required pattern="^[0-9]{10}$" title="Phone number must be exactly 10 digits">
                        <label for="phone_number" class="floating-label">Phone Number (10 Digits)</label>
                    </div>

                    <div class="floating-group">
                        <input type="text" name="whom_to_meet" id="whom_to_meet" class="floating-input" placeholder=" " required>
                        <label for="whom_to_meet" class="floating-label">Patient / Staff to Meet</label>
                    </div>

                    <div class="floating-group">
                        <textarea name="purpose_of_visit" id="purpose_of_visit" rows="3" class="floating-input" style="resize: none;" placeholder=" " required></textarea>
                        <label for="purpose_of_visit" class="floating-label">Reason for Visit</label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-full animate-slide-up" style="margin-top: 1rem;">
                        Submit Record <i class="fa-solid fa-check"></i>
                    </button>
                    
                </form>

                <div style="margin-top: 2rem; text-align: center;">
                    <a href="index.php" style="color: var(--text-muted); font-weight: 600; font-size: 0.875rem;">
                        <i class="fa-solid fa-arrow-left"></i> Back to Home
                    </a>
                </div>

            </div>
        </div>
        
    </div>

</body>
</html>