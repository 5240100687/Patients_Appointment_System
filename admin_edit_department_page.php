<?php
session_start();
$conn = mysqli_connect("localhost", "root", "Daniel1706Vorsah", "patient_appointment_system");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }
if (!isset($_SESSION['user_id'])) { header("Location: log_in_page.php"); exit(); }

if (!isset($_GET['id'])) { header("Location: manage_department_page.php"); exit(); }
$dept_id = $_GET['id'];
$message = "";

$res = mysqli_query($conn, "SELECT * FROM `department` WHERE dept_id='$dept_id'");
$dept = mysqli_fetch_assoc($res);
if (!$dept) { header("Location: manage_department_page.php"); exit(); }

if (isset($_POST['update_department'])) {
    $dept_name = $_POST['dept_name'];
    $description = $_POST['description'];

    $sql = "UPDATE `department` SET dept_name='$dept_name', description='$description' WHERE dept_id='$dept_id'";
    if (mysqli_query($conn, $sql)) {
        header("Location: manage_department_page.php");
        exit();
    } else { $message = "Error: " . mysqli_error($conn); }
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Department</title>
<style>
body{font-family:'Segoe UI',Arial;background:#eef2f7;padding:20px}.container{max-width:500px;margin:auto}.header{background:white;padding:20px;border-radius:12px;display:flex;justify-content:space-between;align-items:center}.header h2{color:#0f766e;margin:0}.btn{padding:9px 16px;border-radius:5px;text-decoration:none;color:white}.btn-teal{background:#0f766e}.panel{background:white;padding:25px;border-radius:12px;margin-top:15px}label{display:block;margin-top:12px;font-weight:bold;font-size:14px}input,textarea{width:100%;padding:10px;border:1px solid #ddd;border-radius:5px;margin-top:5px;box-sizing:border-box}textarea{height:80px;resize:vertical}.submit-btn{width:100%;background:#ff9800;color:white;border:none;padding:12px;border-radius:5px;margin-top:20px;cursor:pointer}.error{background:#ffe0e0;color:#c00;padding:10px;border-radius:5px}.info{background:#e0f2f1;padding:10px;border-radius:5px;font-size:13px}
</style></head>
<body>
<div class="container">
<div class="header"><h2>Edit Department</h2><a href="manage_department_page.php" class="btn btn-teal">Back</a></div>
<div class="panel">
<?php if($message!="") echo "<div class='error'>$message</div>"; ?>
<div class="info">Dept ID: <b><?php echo $dept['dept_id']; ?></b> - ID never changes.</div>
<form method="POST" action="admin_edit_department_page.php?id=<?php echo $dept_id; ?>">
<label>Department Name</label><input type="text" name="dept_name" value="<?php echo $dept['dept_name']; ?>" required>
<label>Description</label><textarea name="description" required><?php echo $dept['description']; ?></textarea>
<button type="submit" name="update_department" class="submit-btn">Update Department</button>
</form>
</div></div></body></html>