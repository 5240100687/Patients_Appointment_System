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

$doctors = mysqli_query($conn, "SELECT d.doctor_id, u.Username, dep.dept_name FROM `doctor` d LEFT JOIN `user` u ON d.user_id=u.user_id LEFT JOIN `department` dep ON d.dept_id=dep.dept_id ORDER BY u.Username ASC");

if (isset($_POST['save'])) {
    $did = $_POST['doctor_id'];
    $day = $_POST['day_of_week'];
    $start = $_POST['start_time'];
    $end = $_POST['end_time'];
    $avail = $_POST['is_available'];

    if ($start >= $end) {
        $message = "Start time must be before End time.";
    } else {
        // Prevent duplicate: same doctor + same day
        $chk = mysqli_query($conn, "SELECT * FROM `doctor_schedule` WHERE doctor_id='$did' AND day_of_week='$day'");
        
        if (mysqli_num_rows($chk) > 0) {
            $message = "This doctor already has a schedule for $day. Edit it instead.";
        } else {
            $r = mysqli_query($conn, "SELECT MAX(CAST(SUBSTRING(schedule_id, 2) AS UNSIGNED)) AS m FROM `doctor_schedule`");
            $row = mysqli_fetch_assoc($r);
            $next = ($row['m'] ? $row['m']+1 : 1);
            $sid = "S" . str_pad($next, 3, "0", STR_PAD_LEFT);
            $sql = "INSERT INTO `doctor_schedule` (schedule_id, doctor_id, day_of_week, start_time, end_time, is_available) VALUES ('$sid','$did','$day','$start','$end','$avail')";
            
            if (mysqli_query($conn, $sql)) {
                header("Location: manage_doctor_schedule_page.php");
                exit();
            } else {
                $message = mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Doctor Schedule</title>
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
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Add Schedule</h2>
            <a href="manage_doctor_schedule_page.php" class="btn btn-teal">Back</a>
        </div>

        <div class="panel">
            <?php if ($message != "") echo "<div class='error'>$message</div>"; ?>

            <form method="POST">
                <label>Doctor</label>
                <select name="doctor_id" required>
                    <option value="">-- Select Doctor --</option>
                    <?php
                    while ($d = mysqli_fetch_assoc($doctors)) {
                    ?>
                        <option value="<?php echo $d['doctor_id']; ?>">
                            <?php echo $d['Username']; ?> - <?php echo $d['dept_name']; ?>
                        </option>
                    <?php
                    }
                    ?>
                </select>

                <label>Day of Week</label>
                <select name="day_of_week" required>
                    <option value="Monday">Monday</option>
                    <option value="Tuesday">Tuesday</option>
                    <option value="Wednesday">Wednesday</option>
                    <option value="Thursday">Thursday</option>
                    <option value="Friday">Friday</option>
                    <option value="Saturday">Saturday</option>
                    <option value="Sunday">Sunday</option>
                </select>

                <label>Start Time</label>
                <input type="time" name="start_time" required>

                <label>End Time</label>
                <input type="time" name="end_time" required>

                <label>Available?</label>
                <select name="is_available">
                    <option value="1">Available</option>
                    <option value="0">Not Available</option>
                </select>

                <button type="submit" name="save" class="submit-btn">
                    Save Schedule
                </button>
            </form>
        </div>
    </div>
</body>
</html>