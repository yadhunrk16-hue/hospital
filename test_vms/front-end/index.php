<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CityCare Hospital - Advanced Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="modern_style.css">
</head>
<body>

    <!-- Background Blobs -->
    <div class="bg-blob blob-1"></div>
    <div class="bg-blob blob-2"></div>
    <div class="bg-blob blob-3"></div>

    <!-- Navigation -->
    <nav class="glass-nav animate-fade-in">
        <a href="index.php" class="brand-logo">
            <i class="fa-solid fa-hospital"></i>
            <span>CityCare.</span>
        </a>
        
        <div class="nav-links">
            <a href="#features" class="d-flex align-center gap-1"><i class="fa-solid fa-star"></i> Services</a>
            <a href="#benefits" class="d-flex align-center gap-1"><i class="fa-solid fa-shield-halved"></i> Why Choose Us</a>
            <a href="doctor_gate.php" class="btn btn-outline" style="border-color: var(--primary); color: var(--primary);"><i class="fa-solid fa-user-doctor"></i> Doctor Portal</a>
            <a href="user_panel.php" class="btn btn-outline"><i class="fa-regular fa-user"></i> Patient Portal</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section animate-slide-up" style="text-align: left; padding-top: 140px;">
        <div class="container">
            <div class="grid grid-2 align-center" style="gap: 3rem;">
                <div>
                    <div class="hero-badge" style="margin-bottom: 1rem;">
                        <i class="fa-solid fa-heart-pulse"></i> Your Health, Our Priority
                    </div>
                    
                    <h1 class="hero-title" style="font-size: clamp(2.5rem, 4vw, 3.5rem); margin-bottom: 1rem;">
                        World-Class Care at<br>
                        <span class="gradient-text">CityCare Hospital</span>
                    </h1>
                    
                    <p class="hero-subtitle" style="margin: 0 0 2rem 0; font-size: 1rem; max-width: 500px;">
                        Providing state-of-the-art medical services with compassionate, expert doctors. Your journey to wellness begins here.
                    </p>
                    
                    <div class="d-flex gap-2">
                        <a href="user_panel.php" class="btn btn-primary" style="padding: 1rem 2rem; font-size: 1rem;">
                            Patient Portal <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a href="doctor_gate.php" class="btn btn-outline" style="padding: 1rem 2rem; font-size: 1rem; background: white; border-color: var(--primary); color: var(--primary);">
                            Doctors
                        </a>
                        <a href="admin_login.php" class="btn btn-outline" style="padding: 1rem 2rem; font-size: 1rem; background: white;">
                            Admin
                        </a>
                    </div>
                </div>
                
                <div style="position: relative;">
                    <!-- Decorative background behind image -->
                    <div style="position: absolute; right: -20px; bottom: -20px; width: 100%; height: 100%; background: var(--primary-light); border-radius: var(--radius-xl); z-index: -1;"></div>
                    <img src="https://images.unsplash.com/photo-1638202993928-7267aad84c31?w=800&h=800&fit=crop" alt="Smiling Doctors" class="animate-fade-in" style="width: 100%; border-radius: var(--radius-xl); box-shadow: var(--shadow-lg); border: 4px solid white;">
                </div>
            </div>

            <!-- Stats Row -->
            <div class="grid grid-4" style="margin-top: 5rem;">
                <div class="feature-card text-center" style="background: rgba(255,255,255,0.8); backdrop-filter: blur(10px);">
                    <div class="icon-box icon-blue" style="margin: 0 auto 1rem;"><i class="fa-solid fa-users"></i></div>
                    <div style="font-size: 2.5rem; font-weight: 800; line-height: 1; margin-bottom: 0.5rem; color: var(--text-heading);">20+</div>
                    <div style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: var(--text-muted);">Departments</div>
                </div>
                
                <div class="feature-card text-center" style="background: rgba(255,255,255,0.8); backdrop-filter: blur(10px);">
                    <div class="icon-box icon-emerald" style="margin: 0 auto 1rem;"><i class="fa-solid fa-shield-halved"></i></div>
                    <div style="font-size: 2.5rem; font-weight: 800; line-height: 1; margin-bottom: 0.5rem; color: var(--text-heading);">100%</div>
                    <div style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: var(--text-muted);">HMIS Secure</div>
                </div>
                
                <div class="feature-card text-center" style="background: rgba(255,255,255,0.8); backdrop-filter: blur(10px);">
                    <div class="icon-box icon-purple" style="margin: 0 auto 1rem;"><i class="fa-solid fa-headset"></i></div>
                    <div style="font-size: 2.5rem; font-weight: 800; line-height: 1; margin-bottom: 0.5rem; color: var(--text-heading);">24/7</div>
                    <div style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: var(--text-muted);">Support Care</div>
                </div>
                
                <div class="feature-card text-center" style="background: rgba(255,255,255,0.8); backdrop-filter: blur(10px);">
                    <div class="icon-box icon-orange" style="margin: 0 auto 1rem;"><i class="fa-solid fa-server"></i></div>
                    <div style="font-size: 2.5rem; font-weight: 800; line-height: 1; margin-bottom: 0.5rem; color: var(--text-heading);">99.9%</div>
                    <div style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: var(--text-muted);">Uptime Record</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="section section-light">
        <div class="container">
            <div class="section-header animate-slide-up">
                <div class="section-subtitle">Comprehensive Healthcare</div>
                <h2 class="section-title">Specialized Departments & Services</h2>
                <p style="color: var(--text-muted); max-width: 600px; margin: 0 auto;">CityCare brings together the finest medical professionals and advanced technology to deliver exceptional treatment across every discipline.</p>
            </div>

            <div class="grid grid-4 animate-slide-up">
                
                <div class="feature-card">
                    <div class="icon-box icon-purple"><i class="fa-solid fa-heart-pulse"></i></div>
                    <h3 style="font-size: 1.125rem; margin-bottom: 0.5rem;">Cardiology</h3>
                    <div class="card-tag" style="background: var(--purple-light); color: var(--purple);">Advanced Care</div>
                    <p style="font-size: 0.875rem;">State-of-the-art heart screening, surgical interventions, and post-operative rehabilitation.</p>
                </div>
                
                <div class="feature-card">
                    <div class="icon-box icon-emerald"><i class="fa-solid fa-brain"></i></div>
                    <h3 style="font-size: 1.125rem; margin-bottom: 0.5rem;">Neurology</h3>
                    <div class="card-tag" style="background: var(--accent-light); color: var(--accent);">Specialist Hub</div>
                    <p style="font-size: 0.875rem;">Comprehensive diagnosis and treatment of complex brain, spine, and nervous system disorders.</p>
                </div>

                <div class="feature-card">
                    <div class="icon-box icon-orange"><i class="fa-solid fa-bone"></i></div>
                    <h3 style="font-size: 1.125rem; margin-bottom: 0.5rem;">Orthopedics</h3>
                    <div class="card-tag" style="background: var(--warning-light); color: var(--warning);">Surgery & Rehab</div>
                    <p style="font-size: 0.875rem;">World-class joint replacement, trauma care, and elite sports medicine therapies.</p>
                </div>

                <div class="feature-card">
                    <div class="icon-box icon-red"><i class="fa-solid fa-truck-medical"></i></div>
                    <h3 style="font-size: 1.125rem; margin-bottom: 0.5rem;">Emergency Care</h3>
                    <div class="card-tag" style="background: var(--danger-light); color: var(--danger);">24/7 Response</div>
                    <p style="font-size: 0.875rem;">Round-the-clock emergency room access and rapid-dispatch trauma ambulance fleets.</p>
                </div>
                
                <div class="feature-card" id="benefits">
                    <div class="icon-box icon-blue"><i class="fa-solid fa-microscope"></i></div>
                    <h3 style="font-size: 1.125rem; margin-bottom: 0.5rem;">Advanced Pathology</h3>
                    <div class="card-tag" style="background: var(--primary-light); color: var(--primary);">High Tech Lab</div>
                    <p style="font-size: 0.875rem;">In-house diagnostic laboratory ensuring rapid, perfectly accurate test results.</p>
                </div>
                
                <div class="feature-card">
                    <div class="icon-box" style="background: #e0f2fe; color: #0284c7;"><i class="fa-solid fa-pills"></i></div>
                    <h3 style="font-size: 1.125rem; margin-bottom: 0.5rem;">24/7 Pharmacy</h3>
                    <div class="card-tag" style="background: #e0f2fe; color: #0284c7;">On-Site</div>
                    <p style="font-size: 0.875rem;">Fully stocked dispensary open day and night for your immediate prescription needs.</p>
                </div>

                <div class="feature-card">
                    <div class="icon-box" style="background: #f1f5f9; color: #475569;"><i class="fa-solid fa-children"></i></div>
                    <h3 style="font-size: 1.125rem; margin-bottom: 0.5rem;">Pediatrics</h3>
                    <div class="card-tag" style="background: #f1f5f9; color: #475569;">Child Care</div>
                    <p style="font-size: 0.875rem;">Gentle, specialized medical care dedicated entirely to infants, children, and teens.</p>
                </div>

                <div class="feature-card">
                    <div class="icon-box" style="background: #fce7f3; color: #db2777;"><i class="fa-solid fa-shield-virus"></i></div>
                    <h3 style="font-size: 1.125rem; margin-bottom: 0.5rem;">Intensive Care</h3>
                    <div class="card-tag" style="background: #fce7f3; color: #db2777;">ICU / NICU</div>
                    <p style="font-size: 0.875rem;">Higyly monitored intensive care units equipped with the latest life-saving technology.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- Global CTA -->
    <section class="section section-dark text-center" style="background: var(--primary);">
        <div class="container animate-slide-up">
            <h2 class="section-title">Your Health Is In Good Hands</h2>
            <p style="font-size: 1.125rem; color: rgba(255,255,255,0.8); max-width: 700px; margin: 0 auto 2.5rem;">Book your appointment today or access your medical records instantly through our patient portal.</p>
            
            <a href="user_panel.php" class="btn" style="background: white; color: var(--primary); padding: 1rem 3rem; font-size: 1.125rem; box-shadow: var(--shadow-hover);">
                Access Portal <i class="fa-solid fa-arrow-right"></i>
            </a>
            
            <div style="margin-top: 4rem; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.2); font-size: 0.875rem; color: rgba(255,255,255,0.6);">
                &copy; 2026 CityCare Hospital | Advanced Healthcare
            </div>
        </div>
    </section>

</body>
</html>