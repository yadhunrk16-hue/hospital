<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: admin_login.php");
    exit();
}
include "db_connect.php";

/* Fetch Patients */
$patient_query = mysqli_query($conn,"SELECT id, patient_name, room_number FROM patients WHERE discharge_date IS NULL");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Visitor | MediLink</title>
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
                <h1 class="header-title">Add Visitor</h1>
                <div class="header-subtitle">Register a new visitor securely</div>
            </div>
            <a href="view_visitors.php" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Back to List</a>
        </header>

        <div class="dashboard-content animate-slide-up">
            
            <div class="panel-box" style="max-width: 600px; margin: 0 auto; margin-top: 2rem;">
                
                <?php if(isset($_GET['error']) && $_GET['error']=="phone_exists"): ?>
                    <div class="auth-alert">
                        <i class="fa-solid fa-triangle-exclamation"></i> Phone number already exists!
                    </div>
                <?php endif; ?>
                
                <?php if(isset($_GET['error']) && $_GET['error']=="name_exists"): ?>
                    <div class="auth-alert">
                        <i class="fa-solid fa-triangle-exclamation"></i> Visitor name is already registered!
                    </div>
                <?php endif; ?>

                <form action="save.php" method="POST" onsubmit="return confirm('Are you sure you want to add this visitor?');">
                    
                    <div class="floating-group">
                        <input type="text" name="visitor_name" id="visitor_name" class="floating-input" placeholder=" " required 
                               pattern="^[a-zA-Z\s]+$" title="Enter characters only (no numbers)"
                               oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')">
                        <label for="visitor_name" class="floating-label">Visitor Full Name</label>
                    </div>

                    <div class="floating-group">
                        <input type="text" name="phone_number" id="phone_number" class="floating-input" placeholder=" " required 
                               pattern="^[0-9]{10}$" maxlength="10" title="Enter exactly 10 digits"
                               oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                        <label for="phone_number" class="floating-label">Phone Number (10 Digits)</label>
                    </div>

                    <div class="floating-group">
                        <label style="position: absolute; top: -8px; left: 1rem; font-size: 0.75rem; color: var(--primary); font-weight: 600; background: var(--bg-surface); padding: 0 4px; z-index: 10;">Whom To Meet (Doctor)</label>
                        <select name="whom_to_meet" id="whom_to_meet_select" class="floating-input" style="padding: 1rem;" onchange="togglePaymentSection()">
                            <option value="">-- Select Doctor (Optional) --</option>
                            <?php
                            $query = "SELECT doctor_name FROM doctors";
                            $result = mysqli_query($conn, $query);
                            while($row = mysqli_fetch_assoc($result)) {
                                echo '<option value="'.$row['doctor_name'].'">Dr. '.$row['doctor_name'].'</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <!-- DYNAMIC PAYMENT SECTION -->
                    <div id="payment_section" class="animate-fade-in" style="display: none;">
                        <div class="payment-section">
                            <div class="d-flex justify-between align-center">
                                <h4 style="font-size: 0.9rem;"><i class="fa-solid fa-file-invoice-dollar"></i> Booking Fee Summary</h4>
                                <span class="fee-badge">300/- ₹</span>
                            </div>
                            <p style="font-size: 0.7rem; color: var(--text-muted); margin-top: 0.25rem;">Appointment fee for specialist consultation.</p>
                            
                            <input type="hidden" name="fee_amount" id="fee_amount_input" value="0">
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
                    </div>

                    <div class="floating-group">
                        <label style="position: absolute; top: -8px; left: 1rem; font-size: 0.75rem; color: var(--primary); font-weight: 600; background: var(--bg-surface); padding: 0 4px; z-index: 10;">Patient Connected To</label>
                        <select name="patient_id" class="floating-input" style="padding: 1rem;">
                            <option value="">-- Select Patient (Optional) --</option>
                            <?php while($row = mysqli_fetch_assoc($patient_query)){ ?>
                                <option value="<?php echo $row['id']; ?>">
                                    <?php echo $row['patient_name'] . ' (Room ' . $row['room_number'] . ')'; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="floating-group">
                        <textarea name="purpose_of_visit" id="purpose_of_visit" rows="3" class="floating-input" style="resize: none;" placeholder=" " required></textarea>
                        <label for="purpose_of_visit" class="floating-label">Purpose of Visit</label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-full">
                        <i class="fa-solid fa-floppy-disk"></i> Register Visitor
                    </button>

                </form>

            </div>
            
        </div>
    </main>

    <script>
        function togglePaymentSection() {
            const select = document.getElementById('whom_to_meet_select');
            const paymentDiv = document.getElementById('payment_section');
            const feeInput = document.getElementById('fee_amount_input');
            
            if (select.value !== "") {
                paymentDiv.style.display = 'block';
                feeInput.value = "300";
            } else {
                paymentDiv.style.display = 'none';
                feeInput.value = "0";
            }
        }

        function selectMethod(el) {
            document.querySelectorAll('.method-option').forEach(opt => opt.classList.remove('selected'));
            el.classList.add('selected');
            document.getElementById('payment_method_input').value = el.getAttribute('data-method');
        }
    </script>
</body>
</html>