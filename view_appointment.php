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
$message = "";

// Get Patient_id for this logged-in user
$patient_res = mysqli_query($conn, "SELECT Patient_id FROM patient WHERE user_id = '$user_id'");
if (mysqli_num_rows($patient_res) > 0) {
    $patient_row = mysqli_fetch_assoc($patient_res);
    $Patient_id = $patient_row['Patient_id'];
} else {
    $Patient_id = "";
}

// --- 1. CANCEL ---
if (isset($_POST['cancel'])) {
    $App_id = $_POST['App_id'];
    $sql = "UPDATE appointment SET Status = 'Cancelled' 
            WHERE App_id = '$App_id' AND Patient_id = '$Patient_id'";
    if (mysqli_query($conn, $sql)) {
        $message = "Appointment Cancelled successfully!";
    } else {
        $message = "Error cancelling: " . mysqli_error($conn);
    }
}

// --- 2. RESCHEDULE ---
if (isset($_POST['reschedule'])) {
    $App_id = $_POST['App_id'];
    $new_date = $_POST['new_date'];
    $new_time = $_POST['new_time'];

    if ($new_date < date('Y-m-d')) {
        $message = "Cannot reschedule to a past date!";
    } else {
        // Status back to Pending because your enum has no 'Rescheduled'
        $sql = "UPDATE appointment SET appointment_date = '$new_date', appointment_time = '$new_time', Status = 'Pending' 
                WHERE App_id = '$App_id' AND Patient_id = '$Patient_id'";
        if (mysqli_query($conn, $sql)) {
            $message = "Appointment Rescheduled successfully! Status is now Pending.";
        } else {
            $message = "Error rescheduling: " . mysqli_error($conn);
        }
    }
}

// --- 3. GET APPOINTMENTS - USE doctor_id TO GET DOCTOR NAME ---
$appointments = [];
if ($Patient_id != "") {
    $sql = "SELECT a.App_id, a.appointment_date, a.appointment_time, a.Reason, a.Status,
                   u.Username AS doctor_name
            FROM appointment a
            LEFT JOIN doctor d ON a.doctor_id = d.doctor_id
            LEFT JOIN `user` u ON d.user_id = u.user_id
            WHERE a.Patient_id = '$Patient_id'
            ORDER BY a.appointment_date DESC, a.appointment_time DESC";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        $appointments[] = $row;
    }
}
?>