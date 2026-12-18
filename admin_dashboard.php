<?php
session_start();

$conn = mysqli_connect("localhost", "root", "Daniel1706Vorsah", "patient_appointment_system");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (!isset($_SESSION['user_id'])) {
    header("Location: log_in_page.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_res = mysqli_query($conn, "SELECT * FROM `user` WHERE user_id = '$user_id'");
$admin = mysqli_fetch_assoc($user_res);

$r = mysqli_query($conn, "SELECT COUNT(*) AS c FROM `user`");
$total_users = mysqli_fetch_assoc($r)['c'];
$r = mysqli_query($conn, "SELECT COUNT(*) AS c FROM patient");
$total_patients = mysqli_fetch_assoc($r)['c'];
$r = mysqli_query($conn, "SELECT COUNT(*) AS c FROM doctor");
$total_doctors = mysqli_fetch_assoc($r)['c'];
$r = mysqli_query($conn, "SELECT COUNT(*) AS c FROM department");
$total_departments = mysqli_fetch_assoc($r)['c'];
$r = mysqli_query($conn, "SELECT COUNT(*) AS c FROM appointment");
$total_appointments = mysqli_fetch_assoc($r)['c'];
$r = mysqli_query($conn, "SELECT COUNT(*) AS c FROM appointment WHERE Status = 'Pending'");
$pending_appointments = mysqli_fetch_assoc($r)['c'];
$r = mysqli_query($conn, "SELECT COUNT(*) AS c FROM appointment WHERE Status = 'Completed'");
$completed_appointments = mysqli_fetch_assoc($r)['c'];
$r = mysqli_query($conn, "SELECT COUNT(*) AS c FROM medical_record");
$total_records = mysqli_fetch_assoc($r)['c'];
$r = mysqli_query($conn, "SELECT COUNT(*) AS c FROM prescription");
$total_prescriptions = mysqli_fetch_assoc($r)['c'];

$recent_appointments = [];
$sql = "SELECT a.App_id, a.appointment_date, a.appointment_time, a.Status, pu.Username AS patient_name, du.Username AS doctor_name FROM appointment a LEFT JOIN patient p ON a.Patient_id = p.Patient_id LEFT JOIN `user` pu ON p.user_id = pu.user_id LEFT JOIN doctor d ON a.doctor_id = d.doctor_id LEFT JOIN `user` du ON d.user_id = du.user_id ORDER BY a.App_id DESC LIMIT 5";
$res = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($res)) {
    $recent_appointments[] = $row;
}

$recent_users = [];
$sql2 = "SELECT user_id, Username, email, role FROM `user` ORDER BY user_id DESC LIMIT 5";
$res2 = mysqli_query($conn, $sql2);

while ($row = mysqli_fetch_assoc($res2)) {
    $recent_users[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial;
            background: #eef2f7;
            padding: 20px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header {
            background: white;
            padding: 20px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .header h2 {
            color: #0f766e;
            margin: 0;
        }

        .top-btns {
            display: flex;
            gap: 10px;
        }

        .profile-btn {
            background: #0f766e;
            color: white;
            padding: 9px 16px;
            border-radius: 5px;
            text-decoration: none;
        }

        .logout {
            background: #e74c3c;
            color: white;
            padding: 9px 16px;
            border-radius: 5px;
            text-decoration: none;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin: 20px 0;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            text-decoration: none;
            color: #333;
        }

        .card:hover {
            background: #e8f5e9;
        }

        .card .num {
            font-size: 28px;
            font-weight: bold;
            color: #0f766e;
        }

        .card .label {
            color: #666;
            font-size: 13px;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .panel {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .panel h3 {
            color: #0f766e;
            margin-top: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th,
        td {
            padding: 8px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #0f766e;
            color: white;
        }

        .menu {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin: 15px 0;
        }

        .menu a {
            background: #0f766e;
            color: white;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h2>Welcome, <?php echo $admin['Username']; ?> (Admin)</h2>
                <p style="margin:5px 0; color:#666;">
                    Admin ID: <?php echo $admin['user_id']; ?> | <?php echo $admin['email']; ?>
                </p>
            </div>
            <div class="top-btns">
                <a href="admin_profile_page.php" class="profile-btn">My Profile</a>
                <a href="log_out.php" class="logout">Logout</a>
            </div>
        </div>

        <div class="cards">
            <a href="manage_users_page.php" class="card">
                <div class="num"><?php echo $total_users; ?></div>
                <div class="label">Total Users</div>
            </a>
            <a href="manage_patient_page.php" class="card">
                <div class="num"><?php echo $total_patients; ?></div>
                <div class="label">Total Patients</div>
            </a>
            <a href="manage_doctor_page.php" class="card">
                <div class="num"><?php echo $total_doctors; ?></div>
                <div class="label">Total Doctors</div>
            </a>
            <a href="manage_departments_page.php" class="card">
                <div class="num"><?php echo $total_departments; ?></div>
                <div class="label">Departments</div>
            </a>
            <a href="manage_appointment_page.php" class="card">
                <div class="num"><?php echo $total_appointments; ?></div>
                <div class="label">Total Appointments</div>
            </a>
            <a href="manage_appointments_page.php?filter=Pending" class="card">
                <div class="num" style="color:#ff9800;"><?php echo $pending_appointments; ?></div>
                <div class="label">Pending Appointments</div>
            </a>
            <a href="manage_appointment_page.php?filter=Completed" class="card">
                <div class="num" style="color:#4caf50;"><?php echo $completed_appointments; ?></div>
                <div class="label">Completed</div>
            </a>
            <div class="card">
                <div class="num"><?php echo $total_records; ?></div>
                <div class="label">Medical Records</div>
            </div>
        </div>

        <div class="menu">
            <a href="manage_users_page.php">Manage Users</a>
            <a href="manage_patient_page.php">Manage Patients</a>
            <a href="manage_doctor_page.php">Manage Doctors</a>
            <a href="manage_doctor_schedule_page.php">Manage Doctor Schedule</a>
            <a href="manage_department_page.php">Manage Departments</a>
            <a href="manage_appointment_page.php">Manage Appointments</a>
        </div>

        <div class="grid">
            <div class="panel">
                <h3>Recent Appointments</h3>
                <?php if (empty($recent_appointments)) {
                    echo "<p>No appointments yet.</p>";
                } else {
                ?>
                    <table>
                        <tr>
                            <th>ID</th>
                            <th>Patient</th>
                            <th>Doctor</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                        <?php foreach ($recent_appointments as $a) { ?>
                            <tr>
                                <td><?php echo $a['App_id']; ?></td>
                                <td><?php echo $a['patient_name']; ?></td>
                                <td><?php echo $a['doctor_name']; ?></td>
                                <td><?php echo $a['appointment_date']; ?></td>
                                <td><?php echo $a['Status']; ?></td>
                            </tr>
                        <?php } ?>
                    </table>
                <?php
                }
                ?>
            </div>

            <div class="panel">
                <h3>Recent Users</h3>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Role</th>
                    </tr>
                    <?php foreach ($recent_users as $u) { ?>
                        <tr>
                            <td><?php echo $u['user_id']; ?></td>
                            <td><?php echo $u['Username']; ?></td>
                            <td><?php echo $u['role']; ?></td>
                        </tr>
                    <?php } ?>
                </table>
                <p style="font-size:13px; color:#666;">
                    Total Prescriptions: <?php echo $total_prescriptions; ?>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
