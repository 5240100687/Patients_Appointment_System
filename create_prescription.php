<?php
session_start();
$conn = mysqli_connect("localhost", "root", "Daniel1706Vorsah", "patient_appointment_system");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

if (!isset($_SESSION['user_id'])) {
    header("Location: login_page.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

// Get doctor_id
$doc_res = mysqli_query($conn, "SELECT doctor_id FROM doctor WHERE user_id = '$user_id'");
if (mysqli_num_rows($doc_res) > 0) {
    $doctor_id = mysqli_fetch_assoc($doc_res)['doctor_id'];
} else {
    $doctor_id = "";
}

// Pre-select if doctor came from Medical Record page
$selected_record_id = "";
if (isset($_GET['record_id']) && $_GET['record_id'] != "") {
    $selected_record_id = $_GET['record_id'];
}
if (isset($_GET['App_id']) && $_GET['App_id'] != "" && $selected_record_id == "") {
    // Find record for that appointment
    $r = mysqli_query($conn, "SELECT record_id FROM medical_record WHERE App_id = '" . $_GET['App_id'] . "'");
    if ($r && mysqli_num_rows($r) > 0) {
        $selected_record_id = mysqli_fetch_assoc($r)['record_id'];
    }
}

// --- HANDLE CREATE PRESCRIPTION ---
if (isset($_POST['create_prescription'])) {
    $record_id = $_POST['record_id'];
    $medicine_name = mysqli_real_escape_string($conn, trim($_POST['medicine_name']));
    $dosage = mysqli_real_escape_string($conn, trim($_POST['dosage']));
    $duration = mysqli_real_escape_string($conn, trim($_POST['duration']));
    $instructions = mysqli_real_escape_string($conn, trim($_POST['instructions']));

    // Check record belongs to this doctor
    $check = mysqli_query($conn, "SELECT * FROM medical_record WHERE record_id = '$record_id' AND doctor_id = '$doctor_id'");
    if (mysqli_num_rows($check) == 0) {
        $message = "Medical Record not found or not yours!";
    } else {
        // Generate NEXT prescription_id: PR001, PR002...
        $res = mysqli_query($conn, "SELECT prescription_id FROM prescription ORDER BY prescription_id DESC LIMIT 1");
        if (mysqli_num_rows($res) > 0) {
            $row = mysqli_fetch_assoc($res);
            $num = (int)substr($row['prescription_id'], 2) + 1;
        } else {
            $num = 1;
        }
        $prescription_id = "PR" . str_pad($num, 3, "0", STR_PAD_LEFT);

        $sql = "INSERT INTO prescription (prescription_id, record_id, medicine_name, dosage, duration, instructions)
                VALUES ('$prescription_id', '$record_id', '$medicine_name', '$dosage', '$duration', '$instructions')";

        if (mysqli_query($conn, $sql)) {
            $message = "Prescription $prescription_id Created! Medicine: $medicine_name. <a href='create_prescription_page.php?record_id=$record_id'>+ Add Another Medicine for Same Patient</a> | <a href='doctor_dashboard.php'>Back to Dashboard</a>";
            $selected_record_id = $record_id; // Keep same record selected so doctor can add more
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    }
}

// --- GET MEDICAL RECORDS FOR DROPDOWN - Only this doctor's records ---
$records = [];
if ($doctor_id != "") {
    $sql = "SELECT mr.record_id, mr.App_id, mr.diagnosis,
                   u.Username AS patient_name,
                   a.appointment_date
            FROM medical_record mr
            LEFT JOIN patient p ON mr.Patient_id = p.Patient_id
            LEFT JOIN `user` u ON p.user_id = u.user_id
            LEFT JOIN appointment a ON mr.App_id = a.App_id
            WHERE mr.doctor_id = '$doctor_id'
            ORDER BY mr.date_created DESC";
    $res = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($res)) { $records[] = $row; }
}
?>