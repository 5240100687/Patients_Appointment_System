<?php
session_start();
$conn = mysqli_connect("localhost", "root", "Daniel1706Vorsah", "patient_appointment_system");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }
if (!isset($_SESSION['user_id'])) { header("Location: login_page.php"); exit(); }

if (!isset($_GET['id'])) { header("Location: manage_doctor_page.php"); exit(); }
$doctor_id = $_GET['id'];
$message = "";

$res = mysqli_query($conn, "SELECT d.*, u.Username, u.email, dep.dept_name FROM `doctor` d LEFT JOIN `user` u ON d.user_id = u.user_id LEFT JOIN `department` dep ON d.dept_id = dep.dept_id WHERE d.doctor_id = '$doctor_id'");
$doctor = mysqli_fetch_assoc($res);
if (!$doctor) { header("Location: manage_doctor_page.php"); exit(); }
$depts_res = mysqli_query($conn, "SELECT dept_id, dept_name FROM `department` ORDER BY dept_name ASC");

if (isset($_POST['update_doctor'])) {
    $dept_id = $_POST['dept_id'];
    $specialization = $_POST['specialization'];
    $qualification = $_POST['qualification'];
    $phone = $_POST['phone'];
    $status = $_POST['status'];

    $sql = "UPDATE `doctor` SET dept_id='$dept_id', specialization='$specialization', qualification='$qualification', phone='$phone', status='$status' WHERE doctor_id='$doctor_id'";
    if (mysqli_query($conn, $sql)) {
        header("Location: manage_doctor_page.php");
        exit();
    } else { $message = "Error: " . mysqli_error($conn); }
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Doctor</title>
<style>
body{font-family:'Segoe UI',Arial;background:#eef2f7;padding:20px}.container{max-width:500px;margin:auto}.header{background:white;padding:20px;border-radius:12px;display:flex;justify-content:space-between;align-items:center}.header h2{color:#0f766e;margin:0}.btn{padding:9px 16px;border-radius:5px;text-decoration:none;color:white}.btn-teal{background:#0f766e}.panel{background:white;padding:25px;border-radius:12px;margin-top:15px}label{display:block;margin-top:12px;font-weight:bold;font-size:14px}input,select{width:100%;padding:10px;border:1px solid #ddd;border-radius:5px;margin-top:5px;box-sizing:border-box}.submit-btn{width:100%;background:#ff9800;color:white;border:none;padding:12px;border-radius:5px;margin-top:20px;cursor:pointer}.error{background:#ffe0e0;color:#c00;padding:10px;border-radius:5px}.info{background:#e0f2f1;padding:10px;border-radius:5px;font-size:13px}
</style></head>
<body>
<div class="container">
<div class="header"><h2>Edit Doctor</h2><a href="manage_doctor_page.php" class="btn btn-teal">Back</a></div>
<div class="panel">
<?php if($message!="") echo "<div class='error'>$message</div>"; ?>
<div class="info">Doctor ID: <b><?php echo $doctor['doctor_id']; ?></b> | User Account: <b><?php echo $doctor['Username']; ?></b> (<?php echo $doctor['user_id']; ?>)<br>To change Username / Password, edit in Manage Users.</div>
<form method="POST" action="admin_edit_doctor_page.php?id=<?php echo $doctor_id; ?>">
<label>Department</label>
<select name="dept_id" required>
<?php while($d = mysqli_fetch_assoc($depts_res)) { ?>
<option value="<?php echo $d['dept_id']; ?>" <?php if($doctor['dept_id']==$d['dept_id']) echo 'selected'; ?>><?php echo $d['dept_name']; ?> (<?php echo $d['dept_id']; ?>)</option>
<?php } ?>
</select>
<label>Specialization</label><input type="text" name="specialization" value="<?php echo $doctor['specialization']; ?>" required>
<label>Qualification</label><input type="text" name="qualification" value="<?php echo $doctor['qualification']; ?>" required>
<label>Phone</label><input type="text" name="phone" value="<?php echo $doctor['phone']; ?>" required>
<label>Status</label>
<select name="status" required>
<option value="Active" <?php if($doctor['status']=='Active') echo 'selected'; ?>>Active</option>
<option value="Inactive" <?php if($doctor['status']=='Inactive') echo 'selected'; ?>>Inactive</option>
</select>
<button type="submit" name="update_doctor" class="submit-btn">Update Doctor</button>
</form>
</div></div></body></html>