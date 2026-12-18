<?php
require 'send_mail.php';

$conn = mysqli_connect("localhost", "root", "Daniel1706Vorsah", "patient_appointment_system");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$message = "";
if (isset($_POST['signup'])) {
    $Username = trim($_POST['Username']);
    $email    = trim($_POST['email']);
    $Password = $_POST['Password'];
    $ConfirmPassword = $_POST['ConfirmPassword'];
    $role     = 'Patient'; // Auto-assign - everyone who signs up is a Patient

    $message = "";
if (isset($_POST['signup'])) {
    $Username = trim($_POST['Username']);
    $email    = trim($_POST['email']);
    $Password = $_POST['Password'];
    $ConfirmPassword = $_POST['ConfirmPassword'];
    $role     = 'Patient';

    if ($Password != $ConfirmPassword) {
        $message = "Passwords do not match! Please try again.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format!";
    } else {
        // Your old code continues from here...
        // Check duplicate, generate U ID, INSERT, send welcome email
    }
}

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format!";
    } else {
        // Check if Username or Email already exists
        $check = mysqli_query($conn, "SELECT * FROM `user` WHERE Username = '$Username' OR email = '$email'");
        if (mysqli_num_rows($check) > 0) {
            $message = "Username or Email already taken! Try another one.";
        } else {
            // Generate NEXT user_id: U001, U002...
            $res = mysqli_query($conn, "SELECT user_id FROM `user` ORDER BY user_id DESC LIMIT 1");
            if (mysqli_num_rows($res) > 0) {
                $row = mysqli_fetch_assoc($res);
                $num = (int)substr($row['user_id'], 1) + 1;
            } else {
                $num = 1;
            }
            $user_id = "U" . str_pad($num, 3, "0", STR_PAD_LEFT);

            $sql = "INSERT INTO `user` (user_id, Username, email, Password, role)
                    VALUES ('$user_id', '$Username', '$email', '$Password', '$role')";

            if (mysqli_query($conn, $sql)) {
                // --- SEND WELCOME EMAIL ---
                sendEmail($email, $Username, "Welcome to RoyalCare Hospital", "<h2>Hello $Username,</h2><p>Your account has been created successfully.</p><p><b>User ID:</b> $user_id<br><b>Username:</b> $Username</p><p>You can now login and book appointments.</p>"); {
                    $message = "Account created! Your User ID is $user_id. <a href='login_page.php'>Login Now</a>";
                }
            } else {
                $message = "Error: " . mysqli_error($conn);
            }
        }
    }
}
?>