<?php
session_start();
$conn = mysqli_connect("localhost", "root", "Daniel1706Vorsah", "patient_appointment_system");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

if (!isset($_SESSION['user_id'])) {
    header("Location: login_page.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$Username = isset($_SESSION['Username']) ? $_SESSION['Username'] : '';
$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'Doctor';

// Get full user info for photo + email
$user_res = mysqli_query($conn, "SELECT * FROM `user` WHERE user_id = '$user_id'");
$user_data = mysqli_fetch_assoc($user_res);
if ($user_data) {
    $Username = $user_data['Username'];
    $role = $user_data['role'];
}

// Get doctor_id + specialization for this logged-in doctor
$doctor_id = "";
$specialization = "";
$doc_res = mysqli_query($conn, "SELECT * FROM doctor WHERE user_id = '$user_id'");
if ($doc_res && mysqli_num_rows($doc_res) > 0) {
    $doc_row = mysqli_fetch_assoc($doc_res);
    $doctor_id = $doc_row['doctor_id'];
    $specialization = $doc_row['specialization'];
}

// Stats
$total_app = 0; $pending_app = 0; $today_app = 0; $total_patients = 0;
$today_list = [];
if ($doctor_id != "") {
    $r = mysqli_query($conn, "SELECT COUNT(*) as c FROM appointment WHERE doctor_id = '$doctor_id'");
    if ($r) $total_app = mysqli_fetch_assoc($r)['c'];
    $r = mysqli_query($conn, "SELECT COUNT(*) as c FROM appointment WHERE doctor_id = '$doctor_id' AND Status = 'Pending'");
    if ($r) $pending_app = mysqli_fetch_assoc($r)['c'];
    $r = mysqli_query($conn, "SELECT COUNT(*) as c FROM appointment WHERE doctor_id = '$doctor_id' AND appointment_date = CURDATE()");
    if ($r) $today_app = mysqli_fetch_assoc($r)['c'];
    $r = mysqli_query($conn, "SELECT COUNT(DISTINCT Patient_id) as c FROM appointment WHERE doctor_id = '$doctor_id'");
    if ($r) $total_patients = mysqli_fetch_assoc($r)['c'];

    // Today's appointments list
    $r = mysqli_query($conn, "SELECT a.*, u.Username AS patient_name FROM appointment a LEFT JOIN patient p ON a.Patient_id = p.Patient_id LEFT JOIN `user` u ON p.user_id = u.user_id WHERE a.doctor_id = '$doctor_id' AND a.appointment_date = CURDATE() ORDER BY a.appointment_time ASC LIMIT 5");
    if ($r) { while ($row = mysqli_fetch_assoc($r)) { $today_list[] = $row; } }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Doctor Dashboard</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial; background: #eef2f7; }
        .topbar { background: #0f766e; color: white; padding: 18px 30px; display: flex; justify-content: space-between; align-items: center; }
        .topbar h1 { font-size: 22px; }
        .topbar a { color: white; text-decoration: none; background: rgba(255,255,255,0.2); padding: 8px 14px; border-radius: 20px; margin-left: 8px; font-size: 14px; }
        .topbar a.logout { background: #e53935; }
        .container { max-width: 1000px; margin: 25px auto; padding: 0 20px; }
        .welcome { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); display: flex; align-items: center; gap: 20px; }
        .pic { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 3px solid #0f766e; }
        .letter { width: 80px; height: 80px; border-radius: 50%; background: #0f766e; color: white; font-size: 38px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .welcome h2 { font-size: 24px; color: #222; }
        .welcome p { color: #666; margin-top: 4px; }
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-top: 20px; }
        .stat { background: white; padding: 18px; border-radius: 12px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .stat b { font-size: 28px; color: #0f766e; display: block; }
        .stat span { color: #666; font-size: 13px; }
        .today-box { background: white; padding: 20px; border-radius: 12px; margin-top: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .today-box h3 { margin-bottom: 12px; color: #222; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 9px; border: 1px solid #eee; text-align: left; font-size: 14px; }
        th { background: #f2f2f2; }
        .cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-top: 20px; }
        .card { background: white; padding: 22px; border-radius: 12px; text-decoration: none; color: #222; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .card:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.12); }
        .card .icon { font-size: 32px; }
        .card h3 { margin: 10px 0 5px 0; font-size: 18px; }
        .card p { color: #666; font-size: 13px; line-height: 1.4; }
        @media (max-width: 700px) { .stats, .cards { grid-template-columns: 1fr 1fr; } .welcome { flex-direction: column; text-align: center; } }
    </style>
</head>
<body>

<div class="topbar">
    <h1>🩺 Doctor Dashboard</h1>
    <div>
        <a href="doctor_profile_page.php">My Profile</a>
        <a href="log_out.php" class="logout" onclick="return confirm('Are you sure you want to log out?');">Log Out</a>
    </div>
</div>

<div class="container">

    <div class="welcome">
        <?php if (isset($user_data['profile_image']) && $user_data['profile_image'] != "" && file_exists($user_data['profile_image'])) { ?>
            <img src="<?php echo $user_data['profile_image']; ?>" class="pic">
        <?php } else { ?>
            <div class="letter">Dr</div>
        <?php } ?>
        <div>
            <h2>Welcome, Dr. <?php echo $Username; ?> 👋</h2>
            <p>Doctor ID: <?php echo $doctor_id; ?> | Specialization: <?php echo $specialization; ?> | User ID: <?php echo $user_id; ?></p>
            <p>Role: <?php echo $role; ?></p>
        </div>
    </div>

    <div class="stats">
        <div class="stat"><b><?php echo $today_app; ?></b><span>Today's Appointments</span></div>
        <div class="stat"><b><?php echo $pending_app; ?></b><span>Pending to Confirm</span></div>
        <div class="stat"><b><?php echo $total_app; ?></b><span>Total Appointments</span></div>
        <div class="stat"><b><?php echo $total_patients; ?></b><span>Total Patients Seen</span></div>
    </div>

    <div class="today-box">
        <h3>📅 Today's Appointments - <?php echo date('Y-m-d'); ?></h3>
        <?php if (empty($today_list)) { ?>
            <p style="color:#666;">No appointments today. Enjoy your day!</p>
        <?php } else { ?>
        <table>
            <tr><th>Time</th><th>Patient</th><th>Reason</th><th>Status</th><th>Action</th></tr>
            <?php foreach ($today_list as $a) { ?>
            <tr>
                <td><?php echo $a['appointment_time']; ?></td>
                <td><?php echo $a['patient_name']; ?></td>
                <td><?php echo $a['Reason']; ?></td>
                <td><?php echo $a['Status']; ?></td>
                <td><a href="doctor_appointments_page.php?App_id=<?php echo $a['App_id']; ?>">View</a></td>
            </tr>
            <?php } ?>
        </table>
        <?php } ?>
    </div>

    <div class="cards">
        <a class="card" href="doctor_appointments_page.php">
            <div class="icon">📋</div><h3>My Appointments</h3><p>View, confirm or cancel patient appointments.</p>
        </a>
        <a class="card" href="doctor_schedule_view_page.php">
            <div class="icon">📅</div><h3>My Schedule</h3></p></a>
        <a class="card" href="dr_medical_record_page.php">
            <div class="icon">🩺</div><h3>Medical Records</h3><p>Create diagnosis and notes for a patient.</p>
        </a>
        <a class="card" href="create_prescription_page.php">
            <div class="icon">💊</div><h3>Prescriptions</h3><p>Prescribe medicine for a patient visit.</p>
        </a>
        <a class="card" href="view_patients_page.php">
            <div class="icon">👥</div><h3>My Patients</h3><p>See all patients who booked with you.</p>
        </a>
        <a class="card" href="doctor_profile_page.php">
            <div class="icon">👤</div><h3>My Profile</h3><p>Update your email, password and photo.</p>
        </a>
        <a class="card" href="log_out.php" onclick="return confirm('Are you sure you want to log out?');">
            <div class="icon">🚪</div><h3>Log Out</h3><p>Log out safely from your account.</p>
        </a>
    </div>

</div>

</body>
</html>
