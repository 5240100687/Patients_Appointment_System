<?php
require 'send_mail.php';
session_start();

// 1. Must be logged in as patient
if (!isset($_SESSION['user_id'])) {
    header("Location: login_page.php");
    exit();
}
if (strtolower($_SESSION['role']) != "patient") {
    die("Access denied. Patients only.");
}

$conn = mysqli_connect("localhost", "root", "Daniel1706Vorsah", "patient_appointment_system");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$user_id = $_SESSION['user_id'];

// 2. CHECK - Already registered?
// user_id is UNIQUE in your patient table, so we check with it
$check = mysqli_query($conn, "SELECT * FROM patient WHERE user_id = '$user_id'");
if (mysqli_num_rows($check) > 0) {
    die("You've already registered. <br><br><a href='patient_dashboard.php'>Go back to Dashboard</a>");
}

// 3. If form is submitted, save
$message = "";
if (isset($_POST['register'])) {
    $Patient_name = $_POST['Patient_name'];
    $Gender       = $_POST['Gender'];
    $DOB          = $_POST['DOB'];
    $Contact      = $_POST['Contact'];
    $Residence    = $_POST['Residence'];

    // Auto-generate Patient_id from user_id
    // U002 -> P002 , U005 -> P005
    $Patient_id = "P" . substr($user_id, 1);

    // Auto Registration_date = today
    $Registration_date = date("Y-m-d");

    $sql = "INSERT INTO patient (Patient_id, user_id, Patient_name, Gender, DOB, Contact, Residence, Registration_date)
            VALUES ('$Patient_id', '$user_id', '$Patient_name', '$Gender', '$DOB', '$Contact', '$Residence', '$Registration_date')";

      if (mysqli_query($conn, $sql)) {
        /*get email from User table*/
        $u = mysqli_fetch_assoc(mysqli_query($conn, "SELECT email FROM `user` WHERE user_id='$user_id'"));
        $Email = $u['email'];
        
                // --- SEND WELCOME EMAIL ---
                sendEmail($Email, $Patient_name, "RoyalCare Hospital", "<h2>Hello $Patient_name,</h2><p>Your account has been created successfully.</p><p><b>Patient ID:</b> $Patient_id</p><p>You can now book appointments.</p>"); {
                    $message = "Registration successfull! Your Patient ID is $Patient_id. <a href='patient_dashboard.php'></a>";
                }
            } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>
