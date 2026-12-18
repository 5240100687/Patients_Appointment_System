<?php
session_start();
$conn = mysqli_connect("localhost", "root", "Daniel1706Vorsah", "patient_appointment_system");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }
if (!isset($_SESSION['user_id'])) { header("Location: login_page.php"); exit(); }

// Delete - only doctor record, NOT user account
if (isset($_GET['delete'])) {
    $del = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM `doctor` WHERE doctor_id='$del'");
    header("Location: manage_doctor_page.php");
    exit();
}

$search = isset($_GET['search']) ? $_GET['search'] : "";
$where = "";
if ($search != "") {
    $where = "WHERE u.Username LIKE '%$search%' OR d.specialization LIKE '%$search%' OR dep.dept_name LIKE '%$search%' OR d.doctor_id LIKE '%$search%' OR d.status LIKE '%$search%'";
}
$res = mysqli_query($conn, "SELECT d.*, u.Username, u.email, dep.dept_name FROM `doctor` d LEFT JOIN `user` u ON d.user_id = u.user_id LEFT JOIN `department` dep ON d.dept_id = dep.dept_id $where ORDER BY d.doctor_id ASC");
?>
<!DOCTYPE html>
<html>
<head><title>Manage Doctors</title>
<style>
body{font-family:'Segoe UI',Arial;background:#eef2f7;padding:20px}.container{max-width:1100px;margin:auto}.header{background:white;padding:20px;border-radius:12px;display:flex;justify-content:space-between;align-items:center}.header h2{color:#0f766e;margin:0}.btn{padding:9px 16px;border-radius:5px;text-decoration:none;color:white}.btn-teal{background:#0f766e}.panel{background:white;padding:20px;border-radius:12px;margin-top:15px}.search-row{display:flex;gap:10px;margin-bottom:15px}.search-row input{flex:1;padding:10px;border:1px solid #ddd;border-radius:5px}.search-row button{background:#0f766e;color:white;border:none;padding:10px 20px;border-radius:5px;cursor:pointer}table{width:100%;border-collapse:collapse}th,td{padding:10px;text-align:left;border-bottom:1px solid #eee;font-size:14px}th{background:#f8f9fa}.edit{background:#ff9800;color:white;padding:5px 10px;border-radius:4px;text-decoration:none}.del{background:#f44336;color:white;padding:5px 10px;border-radius:4px;text-decoration:none}.badge-active{background:#d4edda;color:#155724;padding:3px 8px;border-radius:10px;font-size:12px}.badge-inactive{background:#f8d7da;color:#721c24;padding:3px 8px;border-radius:10px;font-size:12px}
</style></head>
<body>
<div class="container">
<div class="header"><h2>Manage Doctors</h2><div><a href="admin_dashboard.php" class="btn btn-teal">Dashboard</a> <a href="admin_add_doctor_page.php" class="btn btn-teal">+ Add Doctor</a></div></div>
<div class="panel">
<form class="search-row" method="GET"><input type="text" name="search" placeholder="Search by name, specialization, department, ID, status..." value="<?php echo $search; ?>"><button type="submit">Search</button></form>
<table><tr><th>Doctor ID</th><th>Name</th><th>Department</th><th>Specialization</th><th>Qualification</th><th>Phone</th><th>Status</th><th>Actions</th></tr>
<?php while($row = mysqli_fetch_assoc($res)) { ?>
<tr>
<td><?php echo $row['doctor_id']; ?></td>
<td><?php echo $row['Username']; ?><br><small style="color:#888"><?php echo $row['user_id']; ?> - <?php echo $row['email']; ?></small></td>
<td><?php echo $row['dept_name']; ?><br><small style="color:#888"><?php echo $row['dept_id']; ?></small></td>
<td><?php echo $row['specialization']; ?></td>
<td><?php echo $row['qualification']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php if($row['status']=='Active') echo '<span class="badge-active">Active</span>'; else echo '<span class="badge-inactive">Inactive</span>'; ?></td>
<td><a class="edit" href="admin_edit_doctor_page.php?id=<?php echo $row['doctor_id']; ?>">Edit</a> <a class="del" href="manage_doctor_page.php?delete=<?php echo $row['doctor_id']; ?>" onclick="return confirm('Delete this doctor record? User account will remain.')">Delete</a></td>
</tr>
<?php } ?>
</table>
</div></div></body></html>