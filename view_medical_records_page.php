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
$role = isset($_SESSION['role']) ? $_SESSION['role'] : '';

// Get full user info for photo + email
$user_res = mysqli_query($conn, "SELECT * FROM `user` WHERE user_id = '$user_id'");
$user_data = mysqli_fetch_assoc($user_res);
if ($user_data) {
    $Username = $user_data['Username'];
    $role = $user_data['role'];
}

// Get Patient_id
$Patient_id = "";
$pat_res = mysqli_query($conn, "SELECT Patient_id FROM patient WHERE user_id = '$user_id'");
if ($pat_res && mysqli_num_rows($pat_res) > 0) {
    $pat_row = mysqli_fetch_assoc($pat_res);
    $Patient_id = $pat_row['Patient_id'];
}

// Counts
$total_app = 0; $pending_app = 0; $total_pres = 0; $total_rec = 0;
if ($Patient_id != "") {
    $r = mysqli_query($conn, "SELECT COUNT(*) as c FROM appointment WHERE Patient_id = '$Patient_id'");
    if ($r) $total_app = mysqli_fetch_assoc($r)['c'];
    $r = mysqli_query($conn, "SELECT COUNT(*) as c FROM appointment WHERE Patient_id = '$Patient_id' AND Status = 'Pending'");
    if ($r) $pending_app = mysqli_fetch_assoc($r)['c'];
    $r = mysqli_query($conn, "SELECT COUNT(*) as c FROM medical_record WHERE Patient_id = '$Patient_id'");
    if ($r) $total_rec = mysqli_fetch_assoc($r)['c'];
    $r = mysqli_query($conn, "SELECT COUNT(*) as c FROM prescription p JOIN medical_record mr ON p.record_id = mr.record_id WHERE mr.Patient_id = '$Patient_id'");
    if ($r) $total_pres = mysqli_fetch_assoc($r)['c'];
}

// Next appointment
$next_app = null;
if ($Patient_id != "") {
    $r = mysqli_query($conn, "SELECT a.*, u.Username AS doctor_name FROM appointment a LEFT JOIN doctor d ON a.doctor_id = d.doctor_id LEFT JOIN `user` u ON d.user_id = u.user_id WHERE a.Patient_id = '$Patient_id' AND a.Status IN ('Pending','Confirmed') AND a.appointment_date >= CURDATE() ORDER BY a.appointment_date ASC, a.appointment_time ASC LIMIT 1");
    if ($r && mysqli_num_rows($r) > 0) $next_app = mysqli_fetch_assoc($r);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Patient Dashboard</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial; background: #eef2f7; }
        .topbar { background: #2a7ae2; color: white; padding: 18px 30px; display: flex; justify-content: space-between; align-items: center; }
        .topbar h1 { font-size: 22px; }
        .topbar a { color: white; text-decoration: none; background: rgba(255,255,255,0.2); padding: 8px 14px; border-radius: 20px; margin-left: 8px; font-size: 14px; }
        .topbar a.logout { background: #e53935; }
        .container { max-width: 1000px; margin: 25px auto; padding: 0 20px; }
        .welcome { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); display: flex; align-items: center; gap: 20px; }
        .pic { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 3px solid #2a7ae2; }
        .letter { width: 80px; height: 80px; border-radius: 50%; background: #2a7ae2; color: white; font-size: 38px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .welcome h2 { font-size: 24px; color: #222; }
        .welcome p { color: #666; margin-top: 4px; }
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-top: 20px; }
        .stat { background: white; padding: 18px; border-radius: 12px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .stat b { font-size: 28px; color: #2a7ae2; display: block; }
        .stat span { color: #666; font-size: 13px; }
        .next { background: #fff3cd; border-left: 5px solid #ff9800; padding: 15px 20px; border-radius: 8px; margin-top: 20px; }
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
    <h1>🏥 Patient Appointment System</h1>
    <div>
        <a href="patient_profile_page.php">My Profile</a>
        <a href="patient_log_out.php" class="logout" onclick="return confirm('Are you sure you want to log out?');">Log Out</a>
    </div>
</div>

<div class="container">

    <div class="welcome">
        <?php if (isset($user_data['profile_image']) && $user_data['profile_image'] != "" && file_exists($user_data['profile_image'])) { ?>
            <img src="<?php echo $user_data['profile_image']; ?>" class="pic">
        <?php } else { ?>
            <div class="letter"><?php echo strtoupper(substr($Username, 0, 1)); ?></div>
        <?php } ?>
        <div>
            <h2>Welcome, <?php echo $Username; ?> 👋</h2>
            <p>Your User ID: <?php echo $user_id; ?></p>
            <p>Your Role: <?php echo $role; ?></p>
        </div>
    </div>

    <div class="stats">
        <div class="stat"><b><?php echo $total_app; ?></b><span>Total Appointments</span></div>
        <div class="stat"><b><?php echo $pending_app; ?></b><span>Pending</span></div>
        <div class="stat"><b><?php echo $total_rec; ?></b><span>Medical Records</span></div>
        <div class="stat"><b><?php echo $total_pres; ?></b><span>Prescriptions</span></div>
    </div>

    <?php if ($next_app) { ?>
    <div class="next">
        <b>📅 Next Appointment:</b> <?php echo $next_app['App_id']; ?> - Dr. <?php echo $next_app['doctor_name']; ?> on <?php echo $next_app['appointment_date']; ?> at <?php echo $next_app['appointment_time']; ?> (<?php echo $next_app['Status']; ?>)
        <a href="view_appointment_page.php">View</a>
    </div>
    <?php } ?>

    <div class="cards">
        <a class="card" href="register_patient_page.php">
            <div class="icon">📝</div><h3>Register</h3><p>Register a new patient account.</p>
        </a>
        <a class="card" href="book_appointment_page.php">
            <div class="icon">📅</div><h3>Book Appointment</h3><p>Book a new appointment with a doctor.</p>
        </a>
        <a class="card" href="view_appointment_page.php">
            <div class="icon">📋</div><h3>My Appointments</h3><p>View, reschedule or cancel your appointments.</p>
        </a>
        <a class="card" href="view_prescription_page.php">
            <div class="icon">💊</div><h3>Prescription</h3><p>View medicines prescribed for your visits.</p>
        </a>
        <a class="card" href="view_medical_records_page.php">
            <div class="icon">🩺</div><h3>Medical Records</h3><p>View your diagnosis and doctor's notes.</p>
        </a>
        <a class="card" href="patient_profile_page.php">
            <div class="icon">👤</div><h3>My Profile</h3><p>Update your email, password and photo.</p>
        </a>
    </div>

</div>

</body>
</html>