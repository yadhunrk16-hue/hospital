<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: admin_login.php");
    exit();
}
include "db_connect.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Patient | CityCare</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="modern_style.css">
</head>
<body class="dashboard-layout">
 
     <!-- SIDEBAR -->
     <?php include "admin_sidebar.php"; ?>
 
     <!-- MAIN AREA -->
     <main class="main-area">
        
        <header class="top-header">
            <div>
                <h1 class="header-title">Admit New Patient</h1>
                <div class="header-subtitle">Register a patient for care</div>
            </div>
            <a href="view_patients.php" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Back to Patient List</a>
        </header>

        <div class="dashboard-content animate-slide-up">
            
            <div class="panel-box" style="max-width: 600px; margin: 0 auto; margin-top: 2rem;">

                <form action="save_patient.php" method="POST">
                    
                    <div class="floating-group">
                        <input type="text" name="patient_name" id="patient_name" class="floating-input" placeholder=" " required 
                               pattern="^[a-zA-Z\s]+$" title="Enter characters only (no numbers)"
                               oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')">
                        <label for="patient_name" class="floating-label">Patient Full Name</label>
                    </div>

                    <div class="floating-group">
                        <input type="text" name="phone_number" id="phone_number" class="floating-input" placeholder=" " required 
                               pattern="^[0-9]{10}$" maxlength="10" title="Enter exactly 10 digits"
                               oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                        <label for="phone_number" class="floating-label">Phone Number (10 Digits)</label>
                    </div>

                    <div class="floating-group">
                        <label style="position: absolute; top: -8px; left: 1rem; font-size: 0.75rem; color: var(--primary); font-weight: 600; background: var(--bg-surface); padding: 0 4px; z-index: 10;">Select Room / Bed</label>
                        <select name="room_number" id="room_number" class="floating-input" style="padding: 1rem;" required>
                            <option value="">-- Select Available Bed --</option>
                            <?php
                            $selected_room = isset($_GET['room']) ? $_GET['room'] : '';
                            // Find rooms not occupied by an active patient
                            $room_query = "
                                SELECT r.room_number, r.ward_type 
                                FROM rooms r
                                LEFT JOIN patients p ON r.room_number = p.room_number AND p.discharge_date IS NULL
                                WHERE p.id IS NULL
                            ";
                            $room_res = mysqli_query($conn, $room_query);
                            while($rm = mysqli_fetch_assoc($room_res)){
                                $is_selected = ($rm['room_number'] == $selected_room) ? 'selected' : '';
                                echo "<option value='{$rm['room_number']}' $is_selected>{$rm['room_number']} ({$rm['ward_type']})</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="floating-group">
                        <input type="text" name="disease" id="disease" class="floating-input" placeholder=" " required pattern="^[a-zA-Z\s]+$" title="Enter characters only">
                        <label for="disease" class="floating-label">Admitting Diagnosis / Disease</label>
                    </div>

                    <div class="floating-group">
                        <label style="position: absolute; top: -8px; left: 1rem; font-size: 0.75rem; color: var(--primary); font-weight: 600; background: var(--bg-surface); padding: 0 4px; z-index: 10;">Assign Doctor</label>
                        <select name="doctor_id" class="floating-input" style="padding: 1rem;" required>
                            <option value="">-- Select Specialist --</option>
                            <?php
                            $query = "SELECT id, doctor_name FROM doctors";
                            $result = mysqli_query($conn, $query);
                            while($row = mysqli_fetch_assoc($result)){
                            ?>
                                <option value="<?php echo $row['id']; ?>"><?php echo $row['doctor_name']; ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="floating-group">
                        <label style="position: absolute; top: -8px; left: 1rem; font-size: 0.75rem; color: var(--primary); font-weight: 600; background: var(--bg-surface); padding: 0 4px; z-index: 10;">Admission Date</label>
                        <input type="date" name="admission_date" class="floating-input" style="padding: 1rem;" required>
                    </div>

                    <!-- MANDATORY PAYMENT SECTION -->
                    <div class="payment-section">
                        <div class="d-flex justify-between align-center">
                            <h4 style="font-size: 0.9rem;"><i class="fa-solid fa-hospital-user"></i> Admission Fee Summary</h4>
                            <span class="fee-badge" style="background: var(--primary-light); color: var(--primary);">1000/- ₹</span>
                        </div>
                        <p style="font-size: 0.7rem; color: var(--text-muted); margin-top: 0.25rem;">Standard hospital admission and registration fee.</p>
                        
                        <input type="hidden" name="fee_amount" value="1000">
                        <input type="hidden" name="payment_method" id="payment_method_input" value="Cash">

                        <div class="payment-method-grid">
                            <div class="method-option selected" data-method="Cash" onclick="selectMethod(this)">
                                <i class="fa-solid fa-money-bill-1"></i>
                                <span>Cash</span>
                            </div>
                            <div class="method-option" data-method="UPI" onclick="selectMethod(this)">
                                <i class="fa-solid fa-mobile-screen-button"></i>
                                <span>UPI</span>
                            </div>
                            <div class="method-option" data-method="Card" onclick="selectMethod(this)">
                                <i class="fa-solid fa-credit-card"></i>
                                <span>Card</span>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-full">
                        <i class="fa-solid fa-bed-pulse"></i> Admit Patient
                    </button>

                </form>

            </div>
            
        </div>
    </main>

    <script>
        function selectMethod(el) {
            document.querySelectorAll('.method-option').forEach(opt => opt.classList.remove('selected'));
            el.classList.add('selected');
            document.getElementById('payment_method_input').value = el.getAttribute('data-method');
        }
    </script>
</body>
</html>
