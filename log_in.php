<?php
session_start();
$conn = mysqli_connect("localhost", "root", "Daniel1706Vorsah", "patient_appointment_system");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

$message = "";

if (isset($_POST['login'])) {
    $user_id = trim($_POST['user_id'] ?? "");
    $username = trim($_POST['username'] ?? "");
    $password = $_POST['password'] ?? "";

    if ($user_id == "" || $username == "" || $password == "") {
        $message = "Please fill in User ID, Username and Password!";
    } else {
        $safe_id = mysqli_real_escape_string($conn, $user_id);
        $safe_name = mysqli_real_escape_string($conn, $username);

        // Find user by USER ID - this is the main key
        $sql = "SELECT * FROM `user` WHERE user_id = '$safe_id' LIMIT 1";
        $res = mysqli_query($conn, $sql);

        if (!$res || mysqli_num_rows($res) == 0) {
            $message = "User ID $user_id not found! Check your User ID or <a href='sign_up_page.php'>Sign Up</a>";
        } else {
            $user = mysqli_fetch_assoc($res);

            // CHECK 1: Does Username match this User ID?
            if (strtolower(trim($user['Username'])) != strtolower($username)) {
                $message = "Username does not match User ID $user_id! This User ID belongs to " . $user['Username'];
            }
            // CHECK 2: Does Password match?
            elseif ($password != $user['Password']) {
                $message = "Wrong password for $user_id! Try again.";
            }
            // SUCCESS - All 3 match
            else {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['Username'] = $user['Username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                // Role is determined by User ID's row
                $role = strtolower(trim($user['role']));

                if ($role == 'patient') {
                    header("Location: patient_dashboard.php");
                    exit();
                } elseif ($role == 'doctor') {
                    header("Location: doctor_dashboard.php");
                    exit();
                } elseif ($role == 'administrator' || $role == 'administator' || $role == 'admin') {
                    header("Location: admin_dashboard.php");
                    exit();
                } else {
                    header("Location: patient_dashboard.php");
                    exit();
                }
            }
        }
    }
}
?>
