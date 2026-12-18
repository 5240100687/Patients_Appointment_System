<?php
session_start();
$conn = mysqli_connect("localhost", "root", "Daniel1706Vorsah", "patient_appointment_system");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login_page.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get Patient_id for this logged-in user
$patient_res = mysqli_query($conn, "SELECT Patient_id FROM patient WHERE user_id = '$user_id'");
if (mysqli_num_rows($patient_res) > 0) {
    $patient_row = mysqli_fetch_assoc($patient_res);
    $Patient_id = $patient_row['Patient_id'];
} else {
    $Patient_id = "";
}

// If patient clicked "View Prescription" from a specific appointment, filter by that App_id
$filter_App_id = "";
if (isset($_GET['App_id']) && $_GET['App_id'] != "") {
    $filter_App_id = mysqli_real_escape_string($conn, $_GET['App_id']);
}

// --- GET PRESCRIPTIONS LINKED TO APPOINTMENT ---
$prescriptions = [];
if ($Patient_id != "") {
    $sql = "SELECT 
                p.prescription_id, p.medicine_name, p.dosage, p.duration, p.instructions,
                mr.record_id, mr.diagnosis,
                a.App_id, a.appointment_date, a.appointment_time, a.Reason, a.Status,
                u.Username AS doctor_name
            FROM prescription p
            JOIN medical_record mr ON p.record_id = mr.record_id
            JOIN appointment a ON mr.App_id = a.App_id
            LEFT JOIN doctor d ON a.doctor_id = d.doctor_id
            LEFT JOIN `user` u ON d.user_id = u.user_id
            WHERE mr.Patient_id = '$Patient_id'";

    // If viewing one appointment only, add filter
    if ($filter_App_id != "") {
        $sql .= " AND a.App_id = '$filter_App_id'";
    }

    $sql .= " ORDER BY a.appointment_date DESC, p.prescription_id ASC";

    $result = mysqli_query($conn, $sql);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $prescriptions[] = $row;
        }
    }
}
?>