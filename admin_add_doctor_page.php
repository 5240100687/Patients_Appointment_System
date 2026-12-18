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

$message = "";

$users_res = mysqli_query($conn, "SELECT user_id, Username, email FROM `user` WHERE role IN ('Doctor','doctor') AND user_id NOT IN (SELECT user_id FROM `doctor`) ORDER BY Username ASC");
$depts_res = mysqli_query($conn, "SELECT dept_id, dept_name FROM `department` ORDER BY dept_name ASC");
$no_users = (mysqli_num_rows($users_res) == 0);

if (isset($_POST['add_doctor'])) {
    $user_id = $_POST['user_id'];
    $dept_id = $_POST['dept_id'];
    $specialization = $_POST['specialization'];
    $qualification = $_POST['qualification'];
    $phone = $_POST['phone'];
    $status = $_POST['status'];

    if ($user_id == "" || $dept_id == "") {
        $message = "Please select User Account and Department. If User list is empty, go to Add User first.";
    } else {
        $r = mysqli_query($conn, "SELECT MAX(CAST(SUBSTRING(doctor_id, 2) AS UNSIGNED)) AS max_num FROM `doctor`");
        $row = mysqli_fetch_assoc($r);
        $next_num = ($row['max_num'] ? $row['max_num'] + 1 : 1);
        $doctor_id = "D" . str_pad($next_num, 3, "0", STR_PAD_LEFT);

        $sql = "INSERT INTO `doctor` (doctor_id, user_id, dept_id, specialization, qualification, phone, status) VALUES ('$doctor_id', '$user_id', '$dept_id', '$specialization', '$qualification', '$phone', '$status')";
        if (mysqli_query($conn, $sql)) {
            header("Location: manage_doctor_page.php");
            exit();
        } else {
            $message = "Insert Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Doctor</title>
    <style>
body {
    font-family: 'Segoe UI', Arial;
    background: #eef2f7;
    padding: 20px;
}

.container {
    max-width: 500px;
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
    padding: 25px;
    border-radius: 12px;
    margin-top: 15px;
}

label {
    display: block;
    margin-top: 12px;
    font-weight: bold;
    font-size: 14px;
}

input,
select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    margin-top: 5px;
    box-sizing: border-box;
}

.submit-btn {
    width: 100%;
    background: #4caf50;
    color: white;
    border: none;
    padding: 12px;
    border-radius: 5px;
    margin-top: 20px;
    cursor: pointer;
}

.error {
    background: #ffe0e0;
    color: #c00;
    padding: 10px;
    border-radius: 5px;
}

.note {
    background: #e0f2f1;
    padding: 10px;
    border-radius: 5px;
    font-size: 13px;
}
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Add Doctor</h2>
            <a href="manage_doctor_page.php" class="btn btn-teal">Back</a>
        </div>

        <div class="panel">
            <?php if ($message != "") echo "<div class='error'>$message</div>"; ?>

            <?php if ($no_users) echo "<div class='error'>No users available! Go to Add User first and create a user with role Doctor.</div>"; ?>

            <div class="note">
                User must be created first in Add User. Only users without a doctor record show here.
            </div>

            <form method="POST" action="admin_add_doctor_page.php">
                <label>Select User Account</label>
                <select name="user_id" required>
                    <option value="">-- Select User --</option>
                    <?php
                    mysqli_data_seek($users_res, 0);
                    while ($u = mysqli_fetch_assoc($users_res)) {
                    ?>
                        <option value="<?php echo $u['user_id']; ?>">
                            <?php echo $u['Username']; ?> (<?php echo $u['user_id']; ?> - <?php echo $u['email']; ?>)
                        </option>
                    <?php
                    }
                    ?>
                </select>

                <label>Department</label>
                <select name="dept_id" required>
                    <option value="">-- Select Department --</option>
                    <?php
                    while ($d = mysqli_fetch_assoc($depts_res)) {
                    ?>
                        <option value="<?php echo $d['dept_id']; ?>">
                            <?php echo $d['dept_name']; ?> (<?php echo $d['dept_id']; ?>)
                        </option>
                    <?php
                    }
                    ?>
                </select>

                <label>Specialization</label>
                <input type="text" name="specialization" placeholder="e.g. General" required>

                <label>Qualification</label>
                <input type="text" name="qualification" placeholder="e.g. MD" required>

                <label>Phone</label>
                <input type="text" name="phone" required>

                <label>Status</label>
                <select name="status" required>
                    <option value="Active" selected>Active</option>
                    <option value="Inactive">Inactive</option>
                </select>

                <button type="submit" name="add_doctor" class="submit-btn">
                    Register Doctor
                </button>
            </form>
        </div>
    </div>
</body>
</html>