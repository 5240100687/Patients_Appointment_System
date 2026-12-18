<?php
session_start();
$conn = mysqli_connect("localhost", "root", "Daniel1706Vorsah", "patient_appointment_system");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }
if (!isset($_SESSION['user_id'])) { header("Location: login_page.php"); exit(); }

if (isset($_GET['delete'])) {
    $del = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM `doctor_schedule` WHERE schedule_id='$del'");
    header("Location: manage_doctor_schedule_page.php"); exit();
}
if (isset($_GET['toggle']) && isset($_GET['val'])) {
    $id = $_GET['toggle']; $v = $_GET['val'];
    mysqli_query($conn, "UPDATE `doctor_schedule` SET is_available='$v' WHERE schedule_id='$id'");
    header("Location: manage_doctor_schedule_page.php"); exit();
}

$filter = isset($_GET['doctor']) ? $_GET['doctor'] : "";
$where = "";
if ($filter != "") $where = "WHERE s.doctor_id='$filter'";

$list = mysqli_query($conn, "SELECT s.*, u.Username, dep.dept_name FROM `doctor_schedule` s LEFT JOIN `doctor` d ON s.doctor_id=d.doctor_id LEFT JOIN `user` u ON d.user_id=u.user_id LEFT JOIN `department` dep ON d.dept_id=dep.dept_id $where ORDER BY u.Username ASC, FIELD(s.day_of_week,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday')");
$docs = mysqli_query($conn, "SELECT d.doctor_id, u.Username FROM `doctor` d LEFT JOIN `user` u ON d.user_id=u.user_id ORDER BY u.Username ASC");
?>
<!DOCTYPE html><html><head><title>Manage Doctor Schedule</title>
<style>body{font-family:'Segoe UI',Arial;background:#eef2f7;padding:20px}.container{max-width:950px;margin:auto}.header{background:white;padding:20px;border-radius:12px;display:flex;justify-content:space-between;align-items:center}.header h2{color:#0f766e;margin:0}.btn{padding:9px 16px;border-radius:5px;text-decoration:none;color:white}.btn-teal{background:#0f766e}.panel{background:white;padding:20px;border-radius:12px;margin-top:15px}.filter{display:flex;gap:10px;margin-bottom:15px}.filter select{flex:1;padding:10px;border:1px solid #ddd;border-radius:5px}.filter button{background:#0f766e;color:white;border:none;padding:10px 20px;border-radius:5px;cursor:pointer}table{width:100%;border-collapse:collapse}th,td{padding:10px;text-align:left;border-bottom:1px solid #eee;font-size:13px}th{background:#f8f9fa}.edit{background:#ff9800;color:white;padding:4px 8px;border-radius:4px;text-decoration:none}.del{background:#f44336;color:white;padding:4px 8px;border-radius:4px;text-decoration:none}.ok{background:#4caf50;color:white;padding:4px 8px;border-radius:4px;text-decoration:none}.grey{background:#888;color:white;padding:4px 8px;border-radius:4px;text-decoration:none}.badge-av{background:#d4edda;color:#155724;padding:3px 8px;border-radius:10px}.badge-off{background:#ffe0e0;color:#c00;padding:3px 8px;border-radius:10px}</style></head><body>
<div class="container"><div class="header"><h2>Manage Doctor Schedule</h2><div><a href="admin_dashboard.php" class="btn btn-teal">Dashboard</a> <a href="admin_add_doctor_schedule_page.php" class="btn btn-teal">+ Add Schedule</a></div></div>
<div class="panel">
<form class="filter" method="GET"><select name="doctor"><option value="">All Doctors</option><?php while($d=mysqli_fetch_assoc($docs)) { $sel=($filter==$d['doctor_id'])?'selected':''; ?><option value="<?php echo $d['doctor_id']; ?>" <?php echo $sel; ?>><?php echo $d['Username']; ?> (<?php echo $d['doctor_id']; ?>)</option><?php } ?></select><button>Filter</button></form>
<table><tr><th>ID</th><th>Doctor / Dept</th><th>Day</th><th>Time</th><th>Status</th><th>Actions</th></tr>
<?php while($row=mysqli_fetch_assoc($list)) { ?>
<tr><td><?php echo $row['schedule_id']; ?></td><td><?php echo $row['Username']; ?><br><small><?php echo $row['dept_name']; ?> - <?php echo $row['doctor_id']; ?></small></td><td><b><?php echo $row['day_of_week']; ?></b></td><td><?php echo date('h:i A', strtotime($row['start_time'])); ?> - <?php echo date('h:i A', strtotime($row['end_time'])); ?></td><td><?php if($row['is_available']==1) echo '<span class="badge-av">Available</span>'; else echo '<span class="badge-off">Not Available</span>'; ?></td>
<td><a class="edit" href="admin_edit_doctor_schedule_page.php?id=<?php echo $row['schedule_id']; ?>">Edit</a> <?php if($row['is_available']==1) echo '<a class="grey" href="manage_doctor_schedule_page.php?toggle='.$row['schedule_id'].'&val=0">Set OFF</a>'; else echo '<a class="ok" href="manage_doctor_schedule_page.php?toggle='.$row['schedule_id'].'&val=1">Set ON</a>'; ?> <a class="del" href="manage_doctor_schedule_page.php?delete=<?php echo $row['schedule_id']; ?>" onclick="return confirm('Delete this schedule?')">Delete</a></td></tr>
<?php } ?></table></div></div></body></html>