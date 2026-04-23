<?php
// admin_sidebar.php - The single source of truth for navigation
// Get the current filename to highlight the active menu item
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar animate-fade-in">
    <div class="sidebar-header">
        <div class="brand-logo" style="font-size: 1.25rem;">
            <i class="fa-solid fa-hospital-user"></i>
            <span style="color: var(--text-heading);">CityCare</span>
        </div>
    </div>

    <nav class="nav-menu">
        <a href="admin_dashboard.php" class="nav-item <?php echo ($current_page == 'admin_dashboard.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-gauge"></i> Dashboard
        </a>
        
        <a href="view_appointments.php" class="nav-item <?php echo ($current_page == 'view_appointments.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-calendar-check"></i> Appointments
        </a>
        
        <a href="view_doctors.php" class="nav-item <?php echo ($current_page == 'view_doctors.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-user-doctor"></i> Doctors
        </a>
        
        <a href="view_patients.php" class="nav-item <?php echo ($current_page == 'view_patients.php' || $current_page == 'patient_dossier.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-hospital-user"></i> Patients
        </a>
        
        <a href="bed_management.php" class="nav-item <?php echo ($current_page == 'bed_management.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-bed-pulse"></i> Bed Management
        </a>
        
        <a href="billing_center.php" class="nav-item <?php echo ($current_page == 'billing_center.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-file-invoice-dollar"></i> Billing center
        </a>
        
        <a href="pharmacy_inventory.php" class="nav-item <?php echo ($current_page == 'pharmacy_inventory.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-pills"></i> Pharmacy
        </a>
        
        <a href="hospital_info.php" class="nav-item <?php echo ($current_page == 'hospital_info.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-circle-info"></i> Hospital Info
        </a>
        
        <a href="view_visitors.php" class="nav-item <?php echo ($current_page == 'view_visitors.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-id-card-clip"></i> Visitors
        </a>
        
        <div class="nav-section-title">Support & Admin</div>
        
        <a href="logout.php" id="logoutBtn" class="nav-item" style="color: var(--danger);">
            <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
        </a>
        
        <div class="upgrade-card">
            <i class="fa-solid fa-bolt bg-icon"></i>
            <div style="width: 32px; height: 32px; background: rgba(255,255,255,0.2); border-radius: 8px; display: flex; align-items:center; justify-content:center; margin-bottom: 0.5rem;">
                <i class="fa-solid fa-plus"></i>
            </div>
            <h4 style="font-size: 0.875rem; color: white;">Quick Actions</h4>
            <p style="font-size: 0.7rem; color: rgba(255,255,255,0.8); line-height: 1.4; margin-top:0.25rem;">Easily manage records.</p>
            <a href="add_patient.php" class="btn text-center" style="display:block; margin-bottom: 0.5rem; background: white; color: var(--primary);">Add Patient</a>
            <a href="add_visitor.php" class="btn text-center" style="display:block; background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.4); color: white;">Register Visitor</a>
        </div>
    </nav>
</aside>
