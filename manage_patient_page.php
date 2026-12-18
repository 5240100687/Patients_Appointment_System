<?php
session_start();
$conn = mysqli_connect("localhost", "root", "Daniel1706Vorsah", "patient_appointment_system");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

if (!isset($_SESSION['user_id'])) {
    header("Location: log_in_page.php");
    exit();
}

// DELETE - must be BEFORE any HTML
if (isset($_GET['delete'])) {
    $del_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM `patient` WHERE Patient_id = '$del_id'");
    header("Location: manage_patient_page.php");
    exit();
}

// Search / Filter
$search = isset($_GET['search']) ? $_GET['search'] : '';
$filter_gender = isset($_GET['gender']) ? $_GET['gender'] : '';

$sql = "SELECT * FROM `patient` WHERE 1=1";
if ($search != '') {
    $sql .= " AND (Patient_name LIKE '%$search%' OR Contact LIKE '%$search%' OR Patient_id LIKE '%$search%')";
}
if ($filter_gender != '') {
    $sql .= " AND Gender = '$filter_gender'";
}
$sql .= " ORDER BY Registration_date DESC";

$res = mysqli_query($conn, $sql);
$patients = [];
while ($row = mysqli_fetch_assoc($res)) { $patients[] = $row; }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Patients</title>
    <style>
        body { font-family: 'Segoe UI', Arial; background: #eef2f7; padding: 20px; }
        .container { max-width: 1100px; margin: auto; }
        .header { background: white; padding: 20px; border-radius: 12px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .header h2 { color: #0f766e; margin: 0; }
        .btn { padding: 7px 12px; border-radius: 5px; text-decoration: none; color: white; font-size: 13px; display: inline-block; }
        .btn-teal { background: #0f766e; }
        .btn-green { background: #4caf50; }
        .btn-orange { background: #ff9800; }
        .btn-red { background: #e53935; }
        .panel { background: white; padding: 20px; border-radius: 12px; margin-top: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); overflow-x: auto; }
        .search-bar { display: flex; gap: 10px; margin-bottom: 15px; }
        .search-bar input, .search-bar select { padding: 9px; border: 1px solid #ddd; border-radius: 5px; }
        .search-bar input { flex: 1; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; white-space: nowrap; }
        th { background: #f8f9fa; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>Manage Patients</h2>
        <div>
            <a href="admin_add_patient_page.php" class="btn btn-green">+ Add Patient</a>
            <a href="admin_dashboard.php" class="btn btn-teal">Dashboard</a>
        </div>
    </div>

    <div class="panel">
        <form method="GET" action="manage_patient_page.php" class="search-bar">
            <input type="text" name="search" placeholder="Search by name, contact, ID..." value="<?php echo $search; ?>">
            <select name="gender">
                <option value="">All Genders</option>
                <option value="Male" <?php if($filter_gender=='Male') echo 'selected'; ?>>Male</option>
                <option value="Female" <?php if($filter_gender=='Female') echo 'selected'; ?>>Female</option>
            </select>
            <button type="submit" class="btn btn-teal">Search</button>
        </form>

        <table>
            <tr><th>Patient ID</th><th>Name</th><th>Gender</th><th>DOB</th><th>Contact</th><th>Residence</th><th>Reg Date</th><th>Actions</th></tr>
            <?php foreach ($patients as $p) { ?>
            <tr>
                <td><?php echo $p['Patient_id']; ?></td>
                <td><?php echo $p['Patient_name']; ?></td>
                <td><?php echo $p['Gender']; ?></td>
                <td><?php echo $p['DOB']; ?></td>
                <td><?php echo $p['Contact']; ?></td>
                <td><?php echo $p['Residence']; ?></td>
                <td><?php echo $p['Registration_date']; ?></td>
                <td>
                    <a href="admin_edit_patient_page.php?id=<?php echo $p['Patient_id']; ?>" class="btn btn-orange">Edit</a>
                    <a href="manage_patient_page.php?delete=<?php echo $p['Patient_id']; ?>" class="btn btn-red" onclick="return confirm('Are you sure you want to delete <?php echo $p['Patient_name']; ?>?');">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>
</body>
</html>