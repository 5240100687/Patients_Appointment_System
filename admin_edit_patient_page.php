<?php
session_start();
$conn = mysqli_connect("localhost", "root", "Daniel1706Vorsah", "patient_appointment_system");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }
if (!isset($_SESSION['user_id'])) { header("Location: log_in_page.php"); exit(); }

if (!isset($_GET['id'])) { header("Location: manage_patient_page.php"); exit(); }
$patient_id = $_GET['id'];
$message = "";

// Get patient + their user account name for display only
$res = mysqli_query($conn, "SELECT p.*, u.Username, u.email FROM `patient` p LEFT JOIN `user` u ON p.user_id = u.user_id WHERE p.Patient_id = '$patient_id'");
$patient = mysqli_fetch_assoc($res);
if (!$patient) { header("Location: manage_patient_page.php"); exit(); }

if (isset($_POST['update_patient'])) {
    $patient_name = $_POST['patient_name'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $contact = $_POST['contact'];
    $residence = $_POST['residence'];

    $sql = "UPDATE `patient` SET Patient_name='$patient_name', Gender='$gender', DOB='$dob', Contact='$contact', Residence='$residence' WHERE Patient_id='$patient_id'";
    if (mysqli_query($conn, $sql)) {
        header("Location: manage_patient_page.php");
        exit();
    } else { $message = "Error: " . mysqli_error($conn); }
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Patient</title>
<style>
body{font-family:'Segoe UI',Arial;background:#eef2f7;padding:20px}.container{max-width:500px;margin:auto}.header{background:white;padding:20px;border-radius:12px;display:flex;justify-content:space-between;align-items:center}.header h2{color:#0f766e;margin:0}.btn{padding:9px 16px;border-radius:5px;text-decoration:none;color:white}.btn-teal{background:#0f766e}.panel{background:white;padding:25px;border-radius:12px;margin-top:15px}label{display:block;margin-top:12px;font-weight:bold;font-size:14px}input,select{width:100%;padding:10px;border:1px solid #ddd;border-radius:5px;margin-top:5px;box-sizing:border-box}.submit-btn{width:100%;background:#ff9800;color:white;border:none;padding:12px;border-radius:5px;margin-top:20px;cursor:pointer}.error{background:#ffe0e0;color:#c00;padding:10px;border-radius:5px}.readonly{background:#f5f5f5;color:#666}.info{background:#e0f2f1;padding:10px;border-radius:5px;font-size:13px}
</style></head>
<body>
<div class="container">
<div class="header"><h2>Edit Patient</h2><a href="manage_patient_page.php" class="btn btn-teal">Back</a></div>
<div class="panel">
<?php if($message!="") echo "<div class='error'>$message</div>"; ?>
<div class="info">Patient ID: <b><?php echo $patient['Patient_id']; ?></b> | User Account: <b><?php echo $patient['Username']; ?></b> (<?php echo $patient['user_id']; ?>) | Reg Date: <?php echo $patient['Registration_date']; ?><br>To change Username / Password, edit in Manage Users.</div>
<form method="POST" action="admin_edit_patient_page.php?id=<?php echo $patient_id; ?>">
<label>Patient Full Name</label><input type="text" name="patient_name" value="<?php echo $patient['Patient_name']; ?>" required>
<label>Gender</label>
<select name="gender" required>
<option value="Male" <?php if($patient['Gender']=='Male') echo 'selected'; ?>>Male</option>
<option value="Female" <?php if($patient['Gender']=='Female') echo 'selected'; ?>>Female</option>
</select>
<label>Date of Birth</label><input type="date" name="dob" value="<?php echo $patient['DOB']; ?>" required>
<label>Contact</label><input type="text" name="contact" value="<?php echo $patient['Contact']; ?>" required>
<label>Residence</label><input type="text" name="residence" value="<?php echo $patient['Residence']; ?>" required>
<button type="submit" name="update_patient" class="submit-btn">Update Patient</button>
</form>
</div></div></body></html>