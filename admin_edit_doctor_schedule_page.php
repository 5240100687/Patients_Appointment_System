<?php
session_start();
$conn = mysqli_connect("localhost", "root", "Daniel1706Vorsah", "patient_appointment_system");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }
if (!isset($_SESSION['user_id'])) { header("Location: login_page.php"); exit(); }

if (!isset($_GET['id'])) { header("Location: manage_doctor_schedule_page.php"); exit(); }
$schedule_id = $_GET['id'];
$message = "";

$res = mysqli_query($conn, "SELECT * FROM `doctor_schedule` WHERE schedule_id='$schedule_id'");
$sch = mysqli_fetch_assoc($res);
if (!$sch) { header("Location: manage_doctor_schedule_page.php"); exit(); }

$doctors = mysqli_query($conn, "SELECT d.doctor_id, u.Username, dep.dept_name FROM `doctor` d LEFT JOIN `user` u ON d.user_id=u.user_id LEFT JOIN `department` dep ON d.dept_id=dep.dept_id ORDER BY u.Username ASC");

if (isset($_POST['update'])) {
    $did = $_POST['doctor_id'];
    $day = $_POST['day_of_week'];
    $start = $_POST['start_time'];
    $end = $_POST['end_time'];
    $avail = $_POST['is_available'];

    if ($start >= $end) {
        $message = "Start time must be before End time.";
    } else {
        // Prevent duplicate - same doctor + same day, but exclude THIS schedule
        $chk = mysqli_query($conn, "SELECT * FROM `doctor_schedule` WHERE doctor_id='$did' AND day_of_week='$day' AND schedule_id != '$schedule_id'");
        if (mysqli_num_rows($chk) > 0) {
            $message = "This doctor already has a schedule for $day. Edit that one instead.";
        } else {
            $sql = "UPDATE `doctor_schedule` SET doctor_id='$did', day_of_week='$day', start_time='$start', end_time='$end', is_available='$avail' WHERE schedule_id='$schedule_id'";
            if (mysqli_query($conn, $sql)) { header("Location: manage_doctor_schedule_page.php"); exit(); }
            else $message = mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Doctor Schedule</title>
<style>
body{font-family:'Segoe UI',Arial;background:#eef2f7;padding:20px}.container{max-width:500px;margin:auto}.header{background:white;padding:20px;border-radius:12px;display:flex;justify-content:space-between;align-items:center}.header h2{color:#0f766e;margin:0}.btn{padding:9px 16px;border-radius:5px;text-decoration:none;color:white}.btn-teal{background:#0f766e}.panel{background:white;padding:25px;border-radius:12px;margin-top:15px}label{display:block;margin-top:12px;font-weight:bold;font-size:14px}input,select{width:100%;padding:10px;border:1px solid #ddd;border-radius:5px;margin-top:5px;box-sizing:border-box}.submit-btn{width:100%;background:#ff9800;color:white;border:none;padding:12px;border-radius:5px;margin-top:20px;cursor:pointer}.error{background:#ffe0e0;color:#c00;padding:10px;border-radius:5px}.info{background:#e0f2f1;padding:10px;border-radius:5px;font-size:13px}
</style></head>
<body>
<div class="container">
<div class="header"><h2>Edit Schedule</h2><a href="manage_doctor_schedule_page.php" class="btn btn-teal">Back</a></div>
<div class="panel">
<?php if($message!="") echo "<div class='error'>$message</div>"; ?>
<div class="info">Schedule ID: <b><?php echo $sch['schedule_id']; ?></b></div>
<form method="POST" action="admin_edit_doctor_schedule_page.php?id=<?php echo $schedule_id; ?>">
<label>Doctor</label>
<select name="doctor_id" required>
<option value="">-- Select Doctor --</option>
<?php while($d=mysqli_fetch_assoc($doctors)) { $sel = ($d['doctor_id']==$sch['doctor_id']) ? 'selected' : ''; ?>
<option value="<?php echo $d['doctor_id']; ?>" <?php echo $sel; ?>><?php echo $d['Username']; ?> - <?php echo $d['dept_name']; ?></option>
<?php } ?>
</select>

<label>Day of Week</label>
<select name="day_of_week" required>
<?php $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday']; ?>
<?php foreach($days as $dy) { $sel = ($dy==$sch['day_of_week']) ? 'selected' : ''; ?>
<option value="<?php echo $dy; ?>" <?php echo $sel; ?>><?php echo $dy; ?></option>
<?php } ?>
</select>

<label>Start Time</label>
<input type="time" name="start_time" value="<?php echo $sch['start_time']; ?>" required>

<label>End Time</label>
<input type="time" name="end_time" value="<?php echo $sch['end_time']; ?>" required>

<label>Available?</label>
<select name="is_available" required>
<option value="1" <?php if($sch['is_available']==1) echo 'selected'; ?>>Available</option>
<option value="0" <?php if($sch['is_available']==0) echo 'selected'; ?>>Not Available</option>
</select>

<button type="submit" name="update" class="submit-btn">Update Schedule</button>
</form>
</div></div>
</body></html>