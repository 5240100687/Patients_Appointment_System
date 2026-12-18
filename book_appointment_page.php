<?php
require 'send_mail.php';
session_start();
$conn = mysqli_connect("localhost", "root", "Daniel1706Vorsah", "patient_appointment_system");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }
if (!isset($_SESSION['user_id'])) { header("Location: log_in.php"); exit(); }

$user_id = $_SESSION['user_id'];

$pr = mysqli_query($conn, "SELECT Patient_id FROM `patient` WHERE user_id='$user_id'");
$prow = mysqli_fetch_assoc($pr);
if (!$prow) { die("Patient record not found. Contact Admin."); }
$Patient_id = $prow['Patient_id'];

$message = "";
$msgClass = "";

function check_smart($conn, $doctor_id, $date, $time) {
    $day = date('l', strtotime($date));
    $sch = mysqli_query($conn, "SELECT * FROM `doctor_schedule` WHERE doctor_id='$doctor_id'");
    if ($sch && mysqli_num_rows($sch) > 0) {
        $found = false;
        while ($s = mysqli_fetch_assoc($sch)) {
            if (strtolower($s['day_of_week']) == strtolower($day) && $s['is_available'] == 1) {
                $found = true;
                if ($time < $s['start_time'] || $time > $s['end_time']) {
                    return "Doctor is only available on $day from " . $s['start_time'] . " to " . $s['end_time'];
                }
            }
        }
        if (!$found) return "Doctor is NOT available on $day. Please choose another day.";
    }
    $chk = mysqli_query($conn, "SELECT * FROM `appointment` WHERE doctor_id='$doctor_id' AND appointment_date='$date' AND appointment_time='$time' AND Status != 'Cancelled'");
    if ($chk && mysqli_num_rows($chk) > 0) return "Doctor already has an appointment at that time. Please choose another time.";
    return "";
}

if (isset($_POST['book'])) {
    $doctor_id = $_POST['doctor_id'];
    $department_id = $_POST['department_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $Reason = mysqli_real_escape_string($conn, $_POST['Reason']);

    $error = check_smart($conn, $doctor_id, $appointment_date, $appointment_time);

    if ($error != "") {
        $message = $error;
        $msgClass = "error";
    } else {
        $res = mysqli_query($conn, "SELECT MAX(CAST(SUBSTRING(App_id,2) AS UNSIGNED)) AS max_id FROM `appointment`");
        $row = mysqli_fetch_assoc($res);
        $next = ($row['max_id'] ?? 0) + 1;
        $App_id = 'A' . str_pad($next, 3, '0', STR_PAD_LEFT);

        $sql = "INSERT INTO `appointment` (App_id, Patient_id, doctor_id, department_id, appointment_date, appointment_time, Reason, Status) VALUES ('$App_id', '$Patient_id', '$doctor_id', '$department_id', '$appointment_date', '$appointment_time', '$Reason', 'Pending')";

        if (mysqli_query($conn, $sql)) {
            $pr2 = mysqli_query($conn, "SELECT email, Username FROM `user` WHERE user_id='$user_id'");
            $p2 = mysqli_fetch_assoc($pr2);
            $patientEmail = $p2['email'];
            $patientName = $p2['Username'];

            $dr1 = mysqli_query($conn, "SELECT user_id FROM `doctor` WHERE doctor_id='$doctor_id'");
            $d1 = mysqli_fetch_assoc($dr1);
            $doc_user_id = $d1['user_id'];

            $dr2 = mysqli_query($conn, "SELECT email, Username FROM `user` WHERE user_id='$doc_user_id'");
            $d2 = mysqli_fetch_assoc($dr2);
            $doctorEmail = $d2['email'];
            $doctorName = $d2['Username'];

                        sendEmail($patientEmail, $patientName, "Appointment Booked - $appointment_date", "<h2>Appointment Booked</h2><p>Hi $patientName,</p><p>Your appointment with <b>Dr. $doctorName</b> is booked.</p><p><b>ID:</b> $App_id<br><b>Date:</b> $appointment_date<br><b>Time:</b> $appointment_time<br><b>Status:</b> Pending</p>");

            sendEmail($doctorEmail, $doctorName, "New Appointment - $patientName", "<h2>New Appointment</h2><p>Hi Dr. $doctorName,</p><p><b>$patientName</b> booked an appointment with you.</p><p><b>Date:</b> $appointment_date<br><b>Time:</b> $appointment_time<br><b>Reason:</b> $Reason</p><p>Please login to Confirm.</p>");

            header("Location: view_appointment_page.php?msg=booked&id=$App_id");
            exit();
        } else {
            $message = "Error booking: " . mysqli_error($conn);
            $msgClass = "error";
        }
    }
}

$depts = mysqli_query($conn, "SELECT * FROM `department` ORDER BY dept_name");
$doctors = mysqli_query($conn, "SELECT d.doctor_id, d.dept_id, u.Username FROM `doctor` d JOIN `user` u ON d.user_id=u.user_id ORDER BY u.Username");
?>
<!DOCTYPE html>
<html>
<head>
<title>Book Appointment</title>
<style>
body{font-family:'Segoe UI',Arial;background:#eef2f7;padding:20px}
.container{max-width:600px;margin:auto;background:white;padding:30px;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,.1)}
.header{background:#007bff;color:white;padding:15px;border-radius:8px;text-align:center;margin-bottom:20px}
label{font-weight:bold;display:block;margin-top:15px}
select,input,textarea{width:100%;padding:10px;margin-top:5px;border:1px solid #ccc;border-radius:6px;box-sizing:border-box}
button{width:100%;padding:12px;background:#007bff;color:white;border:none;border-radius:6px;margin-top:20px;cursor:pointer;font-size:16px}
.success{background:#d4edda;color:#155724;padding:12px;border-radius:6px;margin-bottom:15px}
.error{background:#f8d7da;color:#721c24;padding:12px;border-radius:6px;margin-bottom:15px}
.info{background:#fff3cd;padding:12px;border-radius:6px;margin-bottom:15px}
</style>
</head>
<body>
<div class="container">
<a href="patient_dashboard.php" style="display:inline-block;margin-bottom:15px;padding:8px 16px;background:#6c757d;color:white;text-decoration:none;border-radius:6px;">← Back to Dashboard</a>
<div class="header"><h2>Book Appointment</h2></div>
<?php if($message!=""){ echo "<div class='$msgClass'>$message</div>"; } ?>
<div class="info">Your booking will be <b>Pending</b> until Admin confirms it.</div>
<form method="POST" action="book_appointment_page.php">
<label>Department</label>
<select name="department_id" id="dept" required>
<option value="">-- Select Department --</option>
<?php while($d=mysqli_fetch_assoc($depts)){ ?>
<option value="<?php echo $d['dept_id']; ?>"><?php echo $d['dept_name']; ?></option>
<?php } ?>
</select>
<label>Doctor</label>
<select name="doctor_id" id="doctor" required>
<option value="">-- Select Doctor --</option>
<?php while($doc=mysqli_fetch_assoc($doctors)){ ?>
<option value="<?php echo $doc['doctor_id']; ?>" data-dept="<?php echo $doc['dept_id']; ?>">Dr. <?php echo $doc['Username']; ?></option>
<?php } ?>
</select>
<label>Appointment Date</label>
<input type="date" name="appointment_date" required>
<label>Appointment Time</label>
<input type="time" name="appointment_time" required>
<label>Reason</label>
<textarea name="Reason" required placeholder="Reason for appointment"></textarea>
<button type="submit" name="book">Book Appointment</button>
</form>
</div>
<script>
document.getElementById('dept').addEventListener('change', function(){
    var dept = this.value;
    var options = document.getElementById('doctor').options;
    for(var i=0;i<options.length;i++){
        if(options[i].value==""){ options[i].style.display="block"; continue; }
        options[i].style.display = (options[i].getAttribute('data-dept')==dept) ? "block" : "none";
    }
    document.getElementById('doctor').value="";
});
</script>
</body>
</html>