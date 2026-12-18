<?php
session_start();
$conn = mysqli_connect("localhost", "root", "Daniel1706Vorsah", "patient_appointment_system");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
if (!isset($_SESSION['user_id'])) {
    header("Location: login_page.php");
    exit();
}

if (isset($_GET['delete'])) {
    $del = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM `appointment` WHERE App_id='$del'");
    header("Location: manage_appointment_page.php");
    exit();
}
if (isset($_GET['set_status']) && isset($_GET['id'])) {
    $st = $_GET['set_status'];
    $id = $_GET['id'];
    if (in_array($st, ['Pending', 'Confirmed', 'Cancelled', 'Completed'])) {
        mysqli_query($conn, "UPDATE `appointment` SET Status='$st' WHERE App_id='$id'");
    }
    header("Location: manage_appointment_page.php");
    exit();
}

$search = isset($_GET['search']) ? $_GET['search'] : "";
$filter = isset($_GET['filter']) ? $_GET['filter'] : "";
$where = "WHERE 1=1";
if ($search != "") {
    $where .= " AND (pu.Username LIKE '%$search%' OR du.Username LIKE '%$search%' OR a.App_id LIKE '%$search%' OR a.Reason LIKE '%$search%')";
}
if ($filter != "") {
    $where .= " AND a.Status='$filter'";
}

$res = mysqli_query($conn, "SELECT a.*, pu.Username AS patient_name, du.Username AS doctor_name, dep.dept_name FROM `appointment` a LEFT JOIN `patient` p ON a.Patient_id = p.patient_id LEFT JOIN `user` pu ON p.user_id = pu.user_id LEFT JOIN `doctor` d ON a.doctor_id = d.doctor_id LEFT JOIN `user` du ON d.user_id = du.user_id LEFT JOIN `department` dep ON a.department_id = dep.dept_id $where ORDER BY a.appointment_date DESC, a.appointment_time ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Appointments</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial;
            background: #eef2f7;
            padding: 20px;
        }
        .container {
            max-width: 1150px;
            margin: auto;
        }
        .header {
            background: white;
            padding: 20px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h2 {
            color: #0f766e;
            margin: 0;
        }
        .btn {
            padding: 9px 16px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
        }
        .btn-teal {
            background: #0f766e;
        }
        .panel {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-top: 15px;
        }
        .search-row {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }
        .search-row input,
        .search-row select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .search-row input {
            flex: 1;
        }
        .search-row button {
            background: #0f766e;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 13px;
        }
        th {
            background: #f8f9fa;
        }
        .edit {
            background: #ff9800;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            text-decoration: none;
        }
        .del {
            background: #f44336;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            text-decoration: none;
        }
        .ok {
            background: #4caf50;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            text-decoration: none;
        }
        .grey {
            background: #888;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            text-decoration: none;
        }
    </style>
</head>
    <body>
        <div class="container">
            <div class="header">
                <h2>Manage Appointments</h2>
                <div>
                    <a href="admin_dashboard.php" class="btn btn-teal">Dashboard</a>
                    <a href="admin_add_appointment_page.php" class="btn btn-teal">+ Book for Patient</a>
                </div>
            </div>
            <div class="panel">
                <form class="search-row" method="GET">
                    <input type="text" name="search" placeholder="Search patient, doctor, ID, reason..." value="<?php echo $search; ?>">
                    <select name="filter">
                        <option value="">All Status</option>
                        <option value="Pending" <?php if ($filter == 'Pending') echo 'selected'; ?>>Pending</option>
                        <option value="Confirmed" <?php if ($filter == 'Confirmed') echo 'selected'; ?>>Confirmed</option>
                        <option value="Cancelled" <?php if ($filter == 'Cancelled') echo 'selected'; ?>>Cancelled</option>
                        <option value="Completed" <?php if ($filter == 'Completed') echo 'selected'; ?>>Completed</option>
                    </select>
                    <button>Search</button>
                </form>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Patient</th>
                        <th>Doctor / Dept</th>
                        <th>Date / Time</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                    <?php while ($row = mysqli_fetch_assoc($res)) { ?>
                        <tr>
                            <td><?php echo $row['App_id']; ?></td>
                            <td>
                                <?php echo $row['patient_name']; ?><br>
                                <small><?php echo $row['Patient_id']; ?></small>
                            </td>
                            <td>
                                <?php echo $row['doctor_name']; ?><br>
                                <small><?php echo $row['dept_name']; ?></small>
                            </td>
                            <td>
                                <?php echo $row['appointment_date']; ?><br>
                                <?php echo date('h:i A', strtotime($row['appointment_time'])); ?>
                            </td>
                            <td><?php echo $row['Reason']; ?></td>
                            <td><b><?php echo $row['Status']; ?></b></td>
                            <td>
                                <a class="edit" href="admin_edit_appointment_page.php?id=<?php echo $row['App_id']; ?>">Edit</a>
                                <?php if ($row['Status'] == 'Pending') echo '<a class="ok" href="manage_appointment_page.php?set_status=Confirmed&id=' . $row['App_id'] . '">Confirm</a>'; ?>
                                <?php if ($row['Status'] != 'Cancelled' && $row['Status'] != 'Completed') echo '<a class="grey" href="manage_appointment_page.php?set_status=Cancelled&id=' . $row['App_id'] . '">Cancel</a>'; ?>
                                <a class="del" href="manage_appointment_page.php?delete=<?php echo $row['App_id']; ?>" onclick="return confirm('Delete?')">Delete</a>
                            </td>
                        </tr>
                    <?php } ?>
                </table>
            </div>
        </div>
    </body>
</html>