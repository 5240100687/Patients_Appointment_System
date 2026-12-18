<?php
session_start();
$conn = mysqli_connect("localhost", "root", "Daniel1706Vorsah", "patient_appointment_system");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }
if (!isset($_SESSION['user_id'])) { header("Location: login_page.php"); exit(); }

$user_id = $_SESSION['user_id'];

// Find this doctor's doctor_id from user_id
$dres = mysqli_query($conn, "SELECT d.*, u.Username, u.email, dep.dept_name FROM `doctor` d LEFT JOIN `user` u ON d.user_id=u.user_id LEFT JOIN `department` dep ON d.dept_id=dep.dept_id WHERE d.user_id='$user_id'");
$doc = mysqli_fetch_assoc($dres);
if (!$doc) { echo "No doctor record found for this account."; exit(); }

$doctor_id = $doc['doctor_id'];

// Get my schedules in week order Mon -> Sun
$schedules = mysqli_query($conn, "SELECT * FROM `doctor_schedule` WHERE doctor_id='$doctor_id' ORDER BY FIELD(day_of_week,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday')");

// Count for summary
$total = mysqli_num_rows($schedules);
$avail_count = mysqli_query($conn, "SELECT COUNT(*) as c FROM `doctor_schedule` WHERE doctor_id='$doctor_id' AND is_available=1");
$avail_row = mysqli_fetch_assoc($avail_count);
?>
<!DOCTYPE html>
<html>
<head><title>My Schedule</title>
<style>
body{font-family:'Segoe UI',Arial;background:#eef2f7;padding:20px}.container{max-width:800px;margin:auto}.header{background:white;padding:20px;border-radius:12px;display:flex;justify-content:space-between;align-items:center}.header h2{color:#0f766e;margin:0}.btn{padding:9px 16px;border-radius:5px;text-decoration:none;color:white}.btn-teal{background:#0f766e}.info-card{background:white;padding:20px;border-radius:12px;margin-top:15px;display:flex;gap:20px;align-items:center}.pic{width:70px;height:70px;border-radius:50%;object-fit:cover;border:2px solid #0f766e}.stats{display:flex;gap:15px;margin-top:15px}.stat{background:white;flex:1;padding:15px;border-radius:12px;text-align:center}.stat b{font-size:24px;color:#0f766e}.panel{background:white;padding:20px;border-radius:12px;margin-top:15px}table{width:100%;border-collapse:collapse}th,td{padding:12px;text-align:left;border-bottom:1px solid #eee;font-size:14px}th{background:#f8f9fa}.badge-av{background:#d4edda;color:#155724;padding:4px 10px;border-radius:10px;font-size:12px}.badge-off{background:#ffe0e0;color:#c00;padding:4px 10px;border-radius:10px;font-size:12px}.note{background:#fff3cd;color:#856404;padding:12px;border-radius:8px;font-size:13px;margin-top:15px}.empty{text-align:center;padding:30px;color:#888}
</style></head>
<body>
<div class="container">
<div class="header"><h2>My Schedule</h2><a href="doctor_dashboard.php" class="btn btn-teal">Back to Dashboard</a></div>

<div class="info-card">
<?php $pic = (!empty($doc['profile_image']) && file_exists("uploads/".$doc['profile_image'])) ? "uploads/".$doc['profile_image'] : "https://cdn-icons-png.flaticon.com/512/3135/3135715.png"; ?>
<img src="<?php echo $pic; ?>" class="pic" onerror="this.src='https://cdn-icons-png.flaticon.com/512/3135/3135715.png'">
<div><b style="font-size:18px;">Dr. <?php echo $doc['Username']; ?></b><br><span style="color:#666;font-size:13px;"><?php echo $doc['dept_name']; ?> | <?php echo $doctor_id; ?> | <?php echo $doc['email']; ?></span></div>
</div>

<div class="stats">
<div class="stat"><b><?php echo $total; ?></b><br>Total Days</div>
<div class="stat"><b><?php echo $avail_row['c']; ?></b><br>Available Days</div>
<div class="stat"><b><?php echo $total - $avail_row['c']; ?></b><br>Off Days</div>
</div>

<div class="panel">
<table>
<tr><th>Day</th><th>Time</th><th>Status</th></tr>
<?php
if ($total == 0) {
    echo '<tr><td colspan="3" class="empty">No schedule set yet.<br>Contact Admin to set your schedule.</td></tr>';
} else {
    mysqli_data_seek($schedules, 0);
    while($row = mysqli_fetch_assoc($schedules)) {
?>
<tr>
<td><b><?php echo $row['day_of_week']; ?></b></td>
<td><?php echo date('h:i A', strtotime($row['start_time'])); ?> - <?php echo date('h:i A', strtotime($row['end_time'])); ?></td>
<td><?php if($row['is_available']==1) echo '<span class="badge-av">Available</span>'; else echo '<span class="badge-off">Not Available</span>'; ?></td>
</tr>
<?php } } ?>
</table>
<div class="note">⚠️ This is view-only. If you want to change your schedule, contact Admin. Patients can only book you on your Available days/times.</div>
</div>
</div>
</body></html>