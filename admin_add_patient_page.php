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

$message = "";

// Get users who have role Patient but are NOT yet in patient table
$users_res = mysqli_query($conn, "SELECT user_id, Username, email FROM `user` WHERE role IN ('Patient','patient') AND user_id NOT IN (SELECT user_id FROM `patient`) ORDER BY Username ASC");

if (!$users_res) {
    $message = "User query error: " . mysqli_error($conn);
}

$no_users = (mysqli_num_rows($users_res) == 0);

if (isset($_POST['add_patient'])) {
    $user_id = $_POST['user_id'];
    $patient_name = $_POST['patient_name'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $contact = $_POST['contact'];
    $residence = $_POST['residence'];
    $reg_date = date("Y-m-d");

    if ($user_id == "") {
        $message = "Please select a User Account first. If list is empty, go to Add User first.";
    } else {
        // Generate next Patient_id: P002, P006 -> P007 (using MAX, not COUNT)
        $r = mysqli_query($conn, "SELECT MAX(CAST(SUBSTRING(Patient_id, 2) AS UNSIGNED)) AS max_num FROM `patient`");
        $row = mysqli_fetch_assoc($r);
        $next_num = ($row['max_num'] ? $row['max_num'] + 1 : 1);
        $patient_id = "P" . str_pad($next_num, 3, "0", STR_PAD_LEFT);

        $sql = "INSERT INTO `patient` (Patient_id, user_id, Patient_name, Gender, DOB, Contact, Residence, Registration_date) VALUES ('$patient_id', '$user_id', '$patient_name', '$gender', '$dob', '$contact', '$residence', '$reg_date')";
        if (mysqli_query($conn, $sql)) {
            header("Location: manage_patient_page.php");
            exit();
        } else {
            $message = "Insert Error: " . mysqli_error($conn) . " | SQL: " . $sql;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Patient</title>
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
            <h2>Add Patient</h2>
            <a href="manage_patient_page.php" class="btn btn-teal">Back</a>
        </div>

        <div class="panel">
            <?php if ($message != "") echo "<div class='error'>$message</div>"; ?>

            <?php if ($no_users) echo "<div class='error'>No users available! Go to Add User first and create a user with role Patient, then come back here.</div>"; ?>

            <div class="note">
                User must be created first in Add User. Only users without a patient record show here.
            </div>

            <form method="POST" action="admin_add_patient_page.php">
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

                <label>Patient Full Name</label>
                <input type="text" name="patient_name" required>

                <label>Gender</label>
                <select name="gender" required>
                    <option value="">-- Select --</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>

                <label>Date of Birth</label>
                <input type="date" name="dob" required>

                <label>Contact</label>
                <input type="text" name="contact" required>

                <label>Residence</label>
                <input type="text" name="residence" required>

                <button type="submit" name="add_patient" class="submit-btn">
                    Register Patient
                </button>
            </form>
        </div>
    </div>
</body>
</html>