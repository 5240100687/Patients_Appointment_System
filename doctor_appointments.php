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

// --- ACTIONS: Confirm / Cancel / Complete ---
if (isset($_POST['confirm'])) {
    $App_id = $_POST['App_id'];
    mysqli_query($conn, "UPDATE appointment SET Status = 'Confirmed' WHERE App_id = '$App_id' AND doctor_id = '$doctor_id'");
    $message = "Appointment $App_id Confirmed!";
}
if (isset($_POST['cancel'])) {
    $App_id = $_POST['App_id'];
    mysqli_query($conn, "UPDATE appointment SET Status = 'Cancelled' WHERE App_id = '$App_id' AND doctor_id = '$doctor_id'");
    $message = "Appointment $App_id Cancelled!";
}
if (isset($_POST['complete'])) {
    $App_id = $_POST['App_id'];
    mysqli_query($conn, "UPDATE appointment SET Status = 'Completed' WHERE App_id = '$App_id' AND doctor_id = '$doctor_id'");
    $message = "Appointment $App_id Completed! Now you can create Medical Record.";
}

// --- FILTER ---
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'All';
$where = "WHERE a.doctor_id = '$doctor_id'";
if ($filter != 'All') {
    $where .= " AND a.Status = '$filter'";
}

// --- GET APPOINTMENTS - Show PATIENT NAME, not Patient_id ---
$appointments = [];
if ($doctor_id != "") {
    $sql = "SELECT a.App_id, a.appointment_date, a.appointment_time, a.Reason, a.Status,
                   u.Username AS patient_name, u.email AS patient_email,
                   p.Patient_id
            FROM appointment a
            LEFT JOIN patient p ON a.Patient_id = p.Patient_id
            LEFT JOIN `user` u ON p.user_id = u.user_id
            $where
            ORDER BY a.appointment_date DESC, a.appointment_time DESC";
    $res = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($res)) { $appointments[] = $row; }
}
?>
