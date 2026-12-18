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

$user_id = $_SESSION['user_id'];
$message = "";

// --- 1. GET CURRENT USER INFO ---
$user_res = mysqli_query($conn, "SELECT * FROM `user` WHERE user_id = '$user_id'");
$user_data = mysqli_fetch_assoc($user_res);

// --- 2. UPDATE EMAIL + PASSWORD + IMAGE ---
if (isset($_POST['update_profile'])) {
    $new_email = trim($_POST['email']);
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Check current password is correct before allowing any change
    if ($current_password != $user_data['Password']) {
        $message = "Current password is wrong! No changes made.";
    } elseif (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format!";
    } elseif ($new_password != "" && $new_password != $confirm_password) {
        $message = "New passwords do not match!";
    } else {
        // Check if new email is taken by someone else
        $check = mysqli_query($conn, "SELECT * FROM `user` WHERE email = '$new_email' AND user_id != '$user_id'");
        if (mysqli_num_rows($check) > 0) {
            $message = "This email is already used by another account!";
        } else {
            // --- HANDLE IMAGE UPLOAD ---
            $profile_image = $user_data['profile_image']; // Keep old image if no new one
            if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
                $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                $file_name = $_FILES['profile_image']['name'];
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                if (in_array($file_ext, $allowed)) {
                    // Give it a unique name: U002_123456.jpg
                    $new_file_name = $user_id . "_" . time() . "." . $file_ext;
                    $target = "uploads/" . $new_file_name;
                    if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target)) {
                        // Delete old image if exists
                        if ($profile_image != "" && file_exists($profile_image)) {
                            unlink($profile_image);
                        }
                        $profile_image = $target;
                    } else {
                        $message = "Failed to upload image!";
                    }
                } else {
                    $message = "Only JPG, PNG, GIF allowed for profile picture!";
                }
            }

            if ($message == "" || $message == "Profile updated!") {
                // Decide password: keep old if new is empty, else use new
                $final_password = ($new_password != "") ? $new_password : $user_data['Password'];

                $sql = "UPDATE `user` SET email = '$new_email', Password = '$final_password', profile_image = '$profile_image' 
                        WHERE user_id = '$user_id'";
                if (mysqli_query($conn, $sql)) {
                    $message = "Profile updated successfully!";
                    // Refresh data to show new values
                    $user_res = mysqli_query($conn, "SELECT * FROM `user` WHERE user_id = '$user_id'");
                    $user_data = mysqli_fetch_assoc($user_res);
                } else {
                    $message = "Error: " . mysqli_error($conn);
                }
            }
        }
    }
}
?>