<?php
session_start();
$conn = mysqli_connect("localhost", "root", "Daniel1706Vorsah", "patient_appointment_system");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }
if (!isset($_SESSION['user_id'])) { header("Location: login_page.php"); exit(); }

if (!isset($_GET['id'])) { header("Location: manage_appointment_page.php"); exit(); }
$App_id = $_GET['id'];
$message = "";

$res = mysqli_query($conn, "SELECT * FROM `appointment` WHERE App_id='$App_id'");
$appt = mysqli_fetch_assoc($res);
if (!$appt) { header("Location: manage_appointment_page.php"); exit(); }

// SMART CHECK - excludes this appointment itself
function check_smart($conn, $doctor_id, $date, $time, $exclude_id) {
    $day = date('l', strtotime($date)); // Monday, Tuesday...
    $sch = mysqli_query($conn, "SELECT * FROM `doctor_schedule` WHERE doctor_id='$doctor_id'");
    if (mysqli_num_rows($sch) == 0) return ""; // No schedule set -> allow
    $found = false;
    while ($s = mysqli_fetch_assoc($sch)) {
        if (strtolower($s['day_of_week']) == strtolower($day) && $s['is_available'] == 1) {
            $found = true;
            if ($time < $s['start_time'] || $time > $s['end_time']) return "Doctor is only available on $day from " . date('h:i A', strtotime($s['start_time'])) . " to " . date('h:i A', strtotime($s['end_time']));
        }
    }
    if (!$found) return "Doctor is NOT available on $day. Check his schedule.";
    $chk = mysqli_query($conn, "SELECT * FROM `appointment` WHERE doctor_id='$doctor_id' AND appointment_date='$date' AND appointment_time='$time' AND Status IN ('Pending','Confirmed') AND App_id != '$exclude_id'");
    if (mysqli_num_rows($chk) > 0) return "Doctor already has an appointment at that date/time. Pick another time.";
    return "";
}

$patients = mysqli_query($conn, "SELECT p.patient_id, u.Username FROM `patient` p LEFT JOIN `user` u ON p.user_id=u.user_id ORDER BY u.Username ASC");
$doctors = mysqli_query($conn, "SELECT d.doctor_id, u.Username, d.dept_id, dep.dept_name FROM `doctor` d LEFT JOIN `user` u ON d.user_id=u.user_id LEFT JOIN `department` dep ON d.dept_id=dep.dept_id WHERE d.status='Active' ORDER BY u.Username ASC");
$depts = mysqli_query($conn, "SELECT * FROM `department` ORDER BY dept_name ASC");

if (isset($_POST['update'])) {
    $pid = $_POST['patient_id']; $did = $_POST['doctor_id']; $dept = $_POST['department_id']; $date = $_POST['appointment_date']; $time = $_POST['appointment_time']; $reason = $_POST['Reason']; $status = $_POST['Status'];
    $err = check_smart($conn, $did, $date, $time, $App_id);
    if ($err != "") $message = $err;
    else {
        $sql = "UPDATE `appointment` SET Patient_id='$pid', doctor_id='$did', department_id='$dept', appointment_date='$date', appointment_time='$time', Reason='$reason', Status='$status' WHERE App_id='$App_id'";
        if (mysqli_query($conn, $sql)) { header("Location: manage_appointment_page.php"); exit(); }
        else $message = mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Appointment</title>
<style>
body{font-family:'Segoe UI',Arial;background:#eef2f7;padding:20px}.container{max-width:550px;margin:auto}.header{background:white;padding:20px;border-radius:12px;display:flex;justify-content:space-between;align-items:center}.header h2{color:#0f766e;margin:0}.btn{padding:9px 16px;border-radius:5px;text-decoration:none;color:white}.btn-teal{background:#0f766e}.panel{background:white;padding:25px;border-radius:12px;margin-top:15px}label{display:block;margin-top:12px;font-weight:bold;font-size:14px}input,select,textarea{width:100%;padding:10px;border:1px solid #ddd;border-radius:5px;margin-top:5px;box-sizing:border-box}.submit-btn{width:100%;background:#ff9800;color:white;border:none;padding:12px;border-radius:5px;margin-top:20px;cursor:pointer}.error{background:#ffe0e0;color:#c00;padding:10px;border-radius:5px}.info{background:#e0f2f1;padding:10px;border-radius:5px;font-size:13px}
</style></head>
<body>
<div class="container">
<div class="header"><h2>Edit Appointment</h2><a href="manage_appointment_page.php" class="btn btn-teal">Back</a></div>
<div class="panel">
<?php if($message!="") echo "<div class='error'>$message</div>"; ?>
<div class="info">Appointment ID: <b><?php echo $appt['App_id']; ?></b> - Smart Check is active.</div>
<form method="POST" action="admin_edit_appointment_page.php?id=<?php echo $App_id; ?>">
<label>Select Patient</label>
<select name="patient_id" required>
<?php while($p=mysqli_fetch_assoc($patients)) { $sel = ($p['patient_id']==$appt['Patient_id']) ? 'selected' : ''; ?>
<option value="<?php echo $p['patient_id']; ?>" <?php echo $sel; ?>><?php echo $p['Username']; ?> (<?php echo $p['patient_id']; ?>)</option>
<?php } ?>
</select>

<label>Department</label>
<select name="department_id" id="dept" required>
<?php mysqli_data_seek($depts, 0); while($d=mysqli_fetch_assoc($depts)) { $sel = ($d['dept_id']==$appt['department_id']) ? 'selected' : ''; ?>
<option value="<?php echo $d['dept_id']; ?>" <?php echo $sel; ?>><?php echo $d['dept_name']; ?></option>
<?php } ?>
</select>

<label>Doctor</label>
<select name="doctor_id" id="doctor" required>
<?php while($d=mysqli_fetch_assoc($doctors)) { $sel = ($d['doctor_id']==$appt['doctor_id']) ? 'selected' : ''; ?>
<option value="<?php echo $d['doctor_id']; ?>" data-dept="<?php echo $d['dept_id']; ?>" <?php echo $sel; ?>><?php echo $d['Username']; ?> - <?php echo $d['dept_name']; ?></option>
<?php } ?>
</select>

<label>Appointment Date</label><input type="date" name="appointment_date" value="<?php echo $appt['appointment_date']; ?>" required>
<label>Appointment Time</label><input type="time" name="appointment_time" value="<?php echo $appt['appointment_time']; ?>" required>
<label>Reason</label><textarea name="Reason" required><?php echo $appt['Reason']; ?></textarea>
<label>Status</label>
<select name="Status" required>
<option value="Pending" <?php if($appt['Status']=='Pending') echo 'selected'; ?>>Pending</option>
<option value="Confirmed" <?php if($appt['Status']=='Confirmed') echo 'selected'; ?>>Confirmed</option>
<option value="Cancelled" <?php if($appt['Status']=='Cancelled') echo 'selected'; ?>>Cancelled</option>
<option value="Completed" <?php if($appt['Status']=='Completed') echo 'selected'; ?>>Completed</option>
</select>
<button type="submit" name="update" class="submit-btn">Update Appointment</button>
</form>
</div></div>
<script>
document.getElementById('dept').addEventListener('change', function(){ var v=this.value; document.querySelectorAll('#doctor option').forEach(o=>{ if(!o.value || o.dataset.dept==v) o.style.display=''; else o.style.display='none'; }); document.getElementById('doctor').value=''; });
document.getElementById('doctor').addEventListener('change', function(){ var o=this.selectedOptions[0]; if(o && o.dataset.dept) document.getElementById('dept').value=o.dataset.dept; });
</script>
</body></html>