<?php
include "db_connect.php";

echo "<h1>Database Migration - Payment System</h1>";

// Add columns to visitors
$v_sql = "ALTER TABLE visitors 
          ADD COLUMN IF NOT EXISTS fee_amount INT(11) DEFAULT 0,
          ADD COLUMN IF NOT EXISTS payment_method VARCHAR(50) DEFAULT NULL,
          ADD COLUMN IF NOT EXISTS payment_status VARCHAR(20) DEFAULT 'Completed'";

if(mysqli_query($conn, $v_sql)) {
    echo "<p style='color:green;'>[SUCCESS] Updated VISITORS table with payment status.</p>";
} else {
    echo "<p style='color:red;'>[ERROR] Failed to update VISITORS: " . mysqli_error($conn) . "</p>";
}

// Add columns to patients
$p_sql = "ALTER TABLE patients 
          ADD COLUMN IF NOT EXISTS fee_amount INT(11) DEFAULT 0,
          ADD COLUMN IF NOT EXISTS payment_method VARCHAR(50) DEFAULT NULL,
          ADD COLUMN IF NOT EXISTS payment_status VARCHAR(20) DEFAULT 'Completed',
          ADD COLUMN IF NOT EXISTS discharge_date DATE DEFAULT NULL";

if(mysqli_query($conn, $p_sql)) {
    echo "<p style='color:green;'>[SUCCESS] Updated PATIENTS table with payment status and discharge date.</p>";
} else {
    echo "<p style='color:red;'>[ERROR] Failed to update PATIENTS: " . mysqli_error($conn) . "</p>";
}

// 3. Create medical_history table
$m_sql = "CREATE TABLE IF NOT EXISTS medical_history (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            patient_id INT(11) NOT NULL,
            doctor_id INT(11) NOT NULL,
            diagnosis TEXT,
            prescription TEXT,
            treatment_date DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
            FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE
          )";

mysqli_query($conn, $m_sql);

// 4. Create rooms table
$r_sql = "CREATE TABLE IF NOT EXISTS rooms (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            room_number VARCHAR(20) UNIQUE NOT NULL,
            ward_type VARCHAR(50) NOT NULL,
            floor INT(11) DEFAULT 1,
            bed_count INT(11) DEFAULT 1
          )";

if(mysqli_query($conn, $r_sql)) {
    echo "<p style='color:green;'>[SUCCESS] Created ROOMS table for bed management.</p>";
    
    // Seed Rooms if empty
    $check_rooms = mysqli_query($conn, "SELECT id FROM rooms LIMIT 1");
    if(mysqli_num_rows($check_rooms) == 0) {
        $seeds = [
            ['ICU-101', 'ICU', 1], ['ICU-102', 'ICU', 1], ['ER-101', 'Emergency', 1], ['ER-102', 'Emergency', 1],
            ['WARD-201', 'General', 2], ['WARD-202', 'General', 2], ['WARD-203', 'General', 2], ['WARD-204', 'General', 2],
            ['PRI-301', 'Private', 3], ['PRI-302', 'Private', 3], ['PRI-303', 'Private', 3], ['PRI-304', 'Private', 3],
            ['DEL-401', 'Deluxe', 4], ['DEL-402', 'Deluxe', 4], ['DEL-403', 'Deluxe', 4], ['DEL-404', 'Deluxe', 4]
        ];
        foreach($seeds as $s) {
            mysqli_query($conn, "INSERT INTO rooms (room_number, ward_type, floor) VALUES ('{$s[0]}', '{$s[1]}', {$s[2]})");
        }
        echo "<p style='color:blue;'>[INFO] Seeded 16 hospital rooms across 4 floors.</p>";
    }
} else {
    echo "<p style='color:red;'>[ERROR] Failed to create ROOMS table: " . mysqli_error($conn) . "</p>";
}

// 5. Create pharmacy_stock table
$ph_sql = "CREATE TABLE IF NOT EXISTS pharmacy_stock (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            item_name VARCHAR(100) NOT NULL,
            category VARCHAR(50) NOT NULL,
            quantity INT(11) NOT NULL,
            expiry_date DATE NOT NULL,
            unit_price DECIMAL(10,2) NOT NULL
          )";

if(mysqli_query($conn, $ph_sql)) {
    echo "<p style='color:green;'>[SUCCESS] Created PHARMACY_STOCK table.</p>";
    
    // Seed Pharmacy if empty
    $check_ph = mysqli_query($conn, "SELECT id FROM pharmacy_stock LIMIT 1");
    if(mysqli_num_rows($check_ph) == 0) {
        $ph_seeds = [
            ['Paracetamol 500mg', 'Medicine', 250, '2026-12-31', 5.00],
            ['Amoxicillin 250mg', 'Antibiotic', 8, '2026-06-15', 12.50],
            ['Insulin Regular', 'Injection', 45, '2025-05-01', 450.00],
            ['Ibuprofen 400mg', 'Medicine', 120, '2027-01-20', 8.00],
            ['Sterile Bandages', 'Supply', 300, '2029-10-10', 25.00],
            ['Surgical Masks (Box)', 'Supply', 15, '2028-09-12', 150.00],
            ['Antiseptic Liquid', 'Supply', 5, '2026-04-10', 85.00],
            ['Vitamin C drops', 'Supplement', 60, '2026-08-01', 55.00],
            ['Omeprazole 20mg', 'Medicine', 0, '2026-11-15', 18.00],
            ['Cotton Wool (Roll)', 'Supply', 85, '2030-01-01', 40.00]
        ];
        foreach($ph_seeds as $ps) {
            mysqli_query($conn, "INSERT INTO pharmacy_stock (item_name, category, quantity, expiry_date, unit_price) 
                                 VALUES ('{$ps[0]}', '{$ps[1]}', {$ps[2]}, '{$ps[3]}', {$ps[4]})");
        }
        echo "<p style='color:blue;'>[INFO] Seeded 10 core pharmacy items.</p>";
    }
} else {
    echo "<p style='color:red;'>[ERROR] Failed to create PHARMACY_STOCK table: " . mysqli_error($conn) . "</p>";
}

// 6. Update doctors table with login credentials
$d_sql = "ALTER TABLE doctors 
          ADD COLUMN IF NOT EXISTS login_id VARCHAR(50) DEFAULT NULL,
          ADD COLUMN IF NOT EXISTS password VARCHAR(255) DEFAULT 'doctor123'";

if(mysqli_query($conn, $d_sql)) {
    echo "<p style='color:green;'>[SUCCESS] Updated DOCTORS table with login credentials.</p>";
    
    // Set default login_id for existing doctors if null
    mysqli_query($conn, "UPDATE doctors SET login_id = REPLACE(LOWER(doctor_name), ' ', '.') WHERE login_id IS NULL");
} else {
    echo "<p style='color:red;'>[ERROR] Failed to update DOCTORS: " . mysqli_error($conn) . "</p>";
}

// 7. Create doctor_leaves table
$l_sql = "CREATE TABLE IF NOT EXISTS doctor_leaves (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            doctor_id INT(11) NOT NULL,
            start_date DATE NOT NULL,
            end_date DATE NOT NULL,
            reason TEXT,
            status VARCHAR(20) DEFAULT 'Approved',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE
          )";

if(mysqli_query($conn, $l_sql)) {
    echo "<p style='color:green;'>[SUCCESS] Created DOCTOR_LEAVES table.</p>";
} else {
    echo "<p style='color:red;'>[ERROR] Failed to create DOCTOR_LEAVES: " . mysqli_error($conn) . "</p>";
}

echo "<br><a href='admin_dashboard.php' class='btn btn-primary' style='display:inline-block; margin-right:1rem;'>Back to Admin</a>";
echo "<a href='index.php' class='btn btn-outline' style='display:inline-block;'>Back to Home</a>";
?>
