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
    if ($del_id != $_SESSION['user_id']) {
        mysqli_query($conn, "DELETE FROM `user` WHERE user_id = '$del_id'");
    }
    header("Location: manage_users_page.php");
    exit();
}

// Search / Filter
$search = isset($_GET['search']) ? $_GET['search'] : '';
$filter_role = isset($_GET['role']) ? $_GET['role'] : '';

$sql = "SELECT * FROM `user` WHERE 1=1";
if ($search != '') {
    $sql .= " AND (Username LIKE '%$search%' OR email LIKE '%$search%' OR user_id LIKE '%$search%')";
}
if ($filter_role != '') {
    $sql .= " AND role = '$filter_role'";
}
$sql .= " ORDER BY user_id DESC";

$res = mysqli_query($conn, $sql);
$users = [];
while ($row = mysqli_fetch_assoc($res)) { $users[] = $row; }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <style>
        body { font-family: 'Segoe UI', Arial; background: #eef2f7; padding: 20px; }
        .container { max-width: 1000px; margin: auto; }
        .header { background: white; padding: 20px; border-radius: 12px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .header h2 { color: #0f766e; margin: 0; }
        .btn { padding: 7px 12px; border-radius: 5px; text-decoration: none; color: white; font-size: 13px; display: inline-block; }
        .btn-teal { background: #0f766e; }
        .btn-green { background: #4caf50; }
        .btn-orange { background: #ff9800; }
        .btn-red { background: #e53935; }
        .panel { background: white; padding: 20px; border-radius: 12px; margin-top: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .search-bar { display: flex; gap: 10px; margin-bottom: 15px; }
        .search-bar input, .search-bar select { padding: 9px; border: 1px solid #ddd; border-radius: 5px; }
        .search-bar input { flex: 1; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>Manage Users</h2>
        <div>
            <a href="add_user_page.php" class="btn btn-green">+ Add User</a>
            <a href="admin_dashboard.php" class="btn btn-teal">Dashboard</a>
        </div>
    </div>

    <div class="panel">
        <form method="GET" action="manage_users_page.php" class="search-bar">
            <input type="text" name="search" placeholder="Search by name, email..." value="<?php echo $search; ?>">
            <select name="role">
                <option value="">All Roles</option>
                <option value="Admin" <?php if($filter_role=='Admin') echo 'selected'; ?>>Admin</option>
                <option value="Doctor" <?php if($filter_role=='Doctor') echo 'selected'; ?>>Doctor</option>
                <option value="Patient" <?php if($filter_role=='Patient') echo 'selected'; ?>>Patient</option>
            </select>
            <button type="submit" class="btn btn-teal">Search</button>
        </form>

        <table>
            <tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Actions</th></tr>
            <?php foreach ($users as $u) { ?>
            <tr>
                <td><?php echo $u['user_id']; ?></td>
                <td><?php echo $u['Username']; ?></td>
                <td><?php echo $u['email']; ?></td>
                <td><?php echo $u['role']; ?></td>
                <td>
                    <a href="edit_user_page.php?id=<?php echo $u['user_id']; ?>" class="btn btn-orange">Edit</a>
                    <a href="manage_users_page.php?delete=<?php echo $u['user_id']; ?>" class="btn btn-red" onclick="return confirm('Are you sure you want to delete <?php echo $u['Username']; ?>?');">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>
</body>
</html>