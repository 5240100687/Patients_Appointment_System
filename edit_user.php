<?php
session_start();
$conn = mysqli_connect("localhost", "root", "Daniel1706Vorsah", "patient_appointment_system");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

if (!isset($_SESSION['user_id'])) {
    header("Location: log_in_page.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: manage_users_page.php");
    exit();
}

$id = $_GET['id'];
$message = "";

// Get current user data
$res = mysqli_query($conn, "SELECT * FROM `user` WHERE user_id = '$id'");
$user = mysqli_fetch_assoc($res);

if (!$user) {
    header("Location: manage_users_page.php");
    exit();
}

// Update user
if (isset($_POST['update_user'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $password = $_POST['password'];

    // If password is empty, don't change it. If filled, update it.
    if ($password != '') {
        $sql = "UPDATE `user` SET Username='$username', email='$email', password='$password', role='$role' WHERE user_id='$id'";
    } else {
        $sql = "UPDATE `user` SET Username='$username', email='$email', role='$role' WHERE user_id='$id'";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: manage_users_page.php");
        exit();
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>