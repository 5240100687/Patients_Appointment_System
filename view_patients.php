<?php
session_start();
$conn = mysqli_connect("localhost", "root", "Daniel1706Vorsah", "patient_appointment_system");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

if (!isset($_SESSION['user_id'])) {
    header("Location: login_page.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get doctor_id
$doc_res = mysqli_query($conn, "SELECT doctor_id FROM doctor WHERE user_id = '$user_id'");
if (mysqli_num_rows($doc_res) > 0) {
    $doctor_id = mysqli_fetch_assoc($doc_res)['doctor_id'];
} else {
    $doctor_id = "";
}

// Search box - Doctor can search by patient name
$search = "";
if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = mysqli_real_escape_string($conn, trim($_GET['search']));
}

// --- GET MY PATIENTS - Only patients who booked with this doctor ---
$patients = [];
if ($doctor_id != "") {
    $sql = "SELECT 
                p.Patient_id, p.user_id AS patient_user_id,
                u.Username AS patient_name, u.email AS patient_email, u.profile_image,
                COUNT(a.App_id) AS total_appointments,
                MAX(a.appointment_date) AS last_visit,
                SUM(CASE WHEN a.Status = 'Pending' THEN 1 ELSE 0 END) AS pending_count,
                SUM(CASE WHEN a.Status = 'Completed' THEN 1 ELSE 0 END) AS completed_count
            FROM patient p
            JOIN `user` u ON p.user_id = u.user_id
            JOIN appointment a ON a.Patient_id = p.Patient_id
            WHERE a.doctor_id = '$doctor_id'";

    if ($search != "") {
        $sql .= " AND u.Username LIKE '%$search%'";
    }

    $sql .= " GROUP BY p.Patient_id, p.user_id, u.Username, u.email, u.profile_image
              ORDER BY last_visit DESC";

    $res = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($res)) { $patients[] = $row; }
}
?>
