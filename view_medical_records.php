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

// If patient clicked from a specific appointment, filter by that App_id
$filter_App_id = "";
if (isset($_GET['App_id']) && $_GET['App_id'] != "") {
    $filter_App_id = mysqli_real_escape_string($conn, $_GET['App_id']);
}

// --- GET MEDICAL RECORDS - ONLY FOR THIS PATIENT ---
$records = [];
if ($Patient_id != "") {
    $sql = "SELECT 
                mr.record_id, mr.App_id, mr.diagnosis, mr.notes, mr.date_created,
                a.appointment_date, a.appointment_time, a.Reason, a.Status,
                u.Username AS doctor_name
            FROM medical_record mr
            LEFT JOIN appointment a ON mr.App_id = a.App_id
            LEFT JOIN doctor d ON mr.doctor_id = d.doctor_id
            LEFT JOIN `user` u ON d.user_id = u.user_id
            WHERE mr.Patient_id = '$Patient_id'";

    if ($filter_App_id != "") {
        $sql .= " AND mr.App_id = '$filter_App_id'";
    }

    $sql .= " ORDER BY mr.date_created DESC";

    $result = mysqli_query($conn, $sql);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $records[] = $row;
        }
    }
}
?>