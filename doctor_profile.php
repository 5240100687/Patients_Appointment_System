<?php
session_start();
$conn = mysqli_connect("localhost", "root", "Daniel1706Vorsah", "patient_appointment_system");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

if (!isset($_SESSION['user_id'])) {
    header("Location: login_page.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

$user_res = mysqli_query($conn, "SELECT * FROM `user` WHERE user_id = '$user_id'");
$user_data = mysqli_fetch_assoc($user_res);

$doc_res = mysqli_query($conn, "SELECT d.*, dep.dept_name FROM doctor d LEFT JOIN department dep ON d.dept_id = dep.dept_id WHERE d.user_id = '$user_id'");
$doctor_data = mysqli_fetch_assoc($doc_res);
$doctor_id = $doctor_data ? $doctor_data['doctor_id'] : "";

if (isset($_POST['update_profile'])) {
    $new_email = trim($_POST['email']);
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    $specialization = mysqli_real_escape_string($conn, trim($_POST['specialization']));
    $qualification = mysqli_real_escape_string($conn, trim($_POST['qualification']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));

    $password_error = "";
    if ($new_password != "") {
        if ($current_password == "") {
            $password_error = "Enter your Current Password to change password!";
        } elseif ($current_password != $user_data['Password']) {
            $password_error = "Current password is wrong!";
        } elseif ($new_password != $confirm_password) {
            $password_error = "New passwords do not match!";
        }
    }

    if ($password_error != "") {
        $message = $password_error;
    } elseif (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format!";
    } else {
        $check = mysqli_query($conn, "SELECT * FROM `user` WHERE email = '$new_email' AND user_id != '$user_id'");
        if (mysqli_num_rows($check) > 0) {
            $message = "This email is already used by another account!";
        } else {
            $profile_image = $user_data['profile_image'];
            if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
                $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                $file_ext = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
                if (in_array($file_ext, $allowed)) {
                    $new_file_name = $user_id . "_" . time() . "." . $file_ext;
                    $target = "uploads/" . $new_file_name;
                    if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target)) {
                        if ($profile_image != "" && file_exists($profile_image)) { unlink($profile_image); }
                        $profile_image = $target;
                    }
                } else {
                    $message = "Only JPG, PNG, GIF allowed!";
                }
            }

            if ($message == "") {
                $final_password = ($new_password != "") ? $new_password : $user_data['Password'];
                $sql1 = "UPDATE `user` SET email = '$new_email', Password = '$final_password', profile_image = '$profile_image' WHERE user_id = '$user_id'";
                $sql2 = "UPDATE doctor SET specialization = '$specialization', qualification = '$qualification', phone = '$phone' WHERE user_id = '$user_id'";
                if (mysqli_query($conn, $sql1) && mysqli_query($conn, $sql2)) {
                    $message = "Profile updated successfully!";
                    $user_res = mysqli_query($conn, "SELECT * FROM `user` WHERE user_id = '$user_id'");
                    $user_data = mysqli_fetch_assoc($user_res);
                    $doc_res = mysqli_query($conn, "SELECT d.*, dep.dept_name FROM doctor d LEFT JOIN department dep ON d.dept_id = dep.dept_id WHERE d.user_id = '$user_id'");
                    $doctor_data = mysqli_fetch_assoc($doc_res);
                } else {
                    $message = "Error: " . mysqli_error($conn);
                }
            }
        }
    }
}
?>
