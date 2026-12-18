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

// Get doctor_id for this logged-in doctor
$doc_res = mysqli_query($conn, "SELECT doctor_id FROM doctor WHERE user_id = '$user_id'");
if (mysqli_num_rows($doc_res) > 0) {
    $doctor_id = mysqli_fetch_assoc($doc_res)['doctor_id'];
} else {
    $doctor_id = "";
}

// --- If doctor came from Appointments with ?App_id=A001, lock that appointment ---
$selected_App_id = "";
if (isset($_GET['App_id']) && $_GET['App_id'] != "") {
    $selected_App_id = $_GET['App_id'];
}

// --- HANDLE CREATE RECORD ---
if (isset($_POST['create_record'])) {
    $App_id = $_POST['App_id'];
    $diagnosis = mysqli_real_escape_string($conn, $_POST['diagnosis']);
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);

    // Get Patient_id from the appointment
    $app_res = mysqli_query($conn, "SELECT Patient_id FROM appointment WHERE App_id = '$App_id' AND doctor_id = '$doctor_id'");
    if (mysqli_num_rows($app_res) == 0) {
        $message = "Appointment not found or not yours!";
    } else {
        $Patient_id = mysqli_fetch_assoc($app_res)['Patient_id'];

        // Check if record already exists for this appointment - one record per appointment
        $check = mysqli_query($conn, "SELECT * FROM medical_record WHERE App_id = '$App_id'");
        if (mysqli_num_rows($check) > 0) {
            $message = "Medical Record already exists for $App_id! <a href='doctor_medical_records_page.php'>View Records</a>";
        } else {
            // Generate NEXT record_id: R001, R002...
            $res = mysqli_query($conn, "SELECT record_id FROM medical_record ORDER BY record_id DESC LIMIT 1");
            if (mysqli_num_rows($res) > 0) {
                $row = mysqli_fetch_assoc($res);
                $num = (int)substr($row['record_id'], 1) + 1;
            } else {
                $num = 1;
            }
            $record_id = "R" . str_pad($num, 3, "0", STR_PAD_LEFT);

            $sql = "INSERT INTO medical_record (record_id, App_id, Patient_id, doctor_id, diagnosis, notes, date_created)
                    VALUES ('$record_id', '$App_id', '$Patient_id', '$doctor_id', '$diagnosis', '$notes', NOW())";

            if (mysqli_query($conn, $sql)) {
                // Also mark appointment as Completed if not already
                mysqli_query($conn, "UPDATE appointment SET Status = 'Completed' WHERE App_id = '$App_id'");
                $message = "Medical Record $record_id Created Successfully! <a href='create_prescription_page.php?App_id=$App_id&record_id=$record_id'>+ Add Prescription Now</a>";
            } else {
                $message = "Error: " . mysqli_error($conn);
            }
        }
    }
}

// --- GET APPOINTMENTS FOR DROPDOWN - Only Completed appointments for this doctor ---
$appointments = [];
if ($doctor_id != "") {
    $sql = "SELECT a.App_id, a.appointment_date, a.appointment_time, a.Reason,
                   u.Username AS patient_name
            FROM appointment a
            LEFT JOIN patient p ON a.Patient_id = p.Patient_id
            LEFT JOIN `user` u ON p.user_id = u.user_id
            WHERE a.doctor_id = '$doctor_id' AND a.Status = 'Completed'
            ORDER BY a.appointment_date DESC";
    $res = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($res)) { $appointments[] = $row; }
}
?>
