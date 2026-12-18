<?php
session_start();
$conn = mysqli_connect("localhost", "root", "Daniel1706Vorsah", "patient_appointment_system");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }
if (!isset($_SESSION['user_id'])) { header("Location: login_page.php"); exit(); }

$user_id = $_SESSION['user_id'];
$message = ""; $msg_type = "";

$res = mysqli_query($conn, "SELECT * FROM `user` WHERE user_id='$user_id'");
$user = mysqli_fetch_assoc($res);
if (!$user) { header("Location: login_page.php"); exit(); }

if (isset($_POST['update'])) {
    $new_email = trim($_POST['email']);
    $current = $_POST['current_password'];
    $newpass = $_POST['new_password'];
    $confirmpass = $_POST['confirm_password'];

    // Your Password column is PLAIN TEXT, so use == not password_verify
    if ($current == "") {
        $message = "Enter your Current Password to update profile."; $msg_type = "error";
    } elseif ($current != $user['Password']) {
        $message = "Current Password is wrong."; $msg_type = "error";
    } elseif ($newpass != "" && $newpass != $confirmpass) {
        $message = "New Password and Confirm Password do not match."; $msg_type = "error";
    } else {
        $pic_name = $user['profile_image'];
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['name'] != "") {
            if (!is_dir("uploads")) mkdir("uploads");
            $ext = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg','jpeg','png','gif'])) {
                $pic_name = $user_id . "_" . time() . "." . $ext;
                move_uploaded_file($_FILES['profile_image']['tmp_name'], "uploads/" . $pic_name);
            } else {
                $message = "Only JPG, PNG, GIF allowed."; $msg_type = "error";
            }
        }
        if ($msg_type != "error") {
            if ($newpass != "") {
                $sql = "UPDATE `user` SET email='$new_email', profile_image='$pic_name', Password='$newpass' WHERE user_id='$user_id'";
            } else {
                $sql = "UPDATE `user` SET email='$new_email', profile_image='$pic_name' WHERE user_id='$user_id'";
            }
            if (mysqli_query($conn, $sql)) {
                $message = "Profile updated successfully!"; $msg_type = "success";
                $res = mysqli_query($conn, "SELECT * FROM `user` WHERE user_id='$user_id'");
                $user = mysqli_fetch_assoc($res);
            } else $message = mysqli_error($conn);
        }
    }
}

$pic = (!empty($user['profile_image']) && file_exists("uploads/".$user['profile_image'])) ? "uploads/".$user['profile_image'] : "https://cdn-icons-png.flaticon.com/512/3135/3135715.png";
?>
<!DOCTYPE html>
<html>
<head><title>My Profile - Admin</title>
<style>
body{font-family:'Segoe UI',Arial;background:#eef2f7;padding:20px}.container{max-width:500px;margin:auto;background:white;padding:30px;border-radius:12px;text-align:center}.container h2{color:#0f766e;margin:0}.pic{width:130px;height:130px;border-radius:50%;object-fit:cover;border:3px solid #0f766e;margin:15px auto;display:block}.name{font-weight:bold;font-size:18px}.info{text-align:left;margin-top:20px}.info p{margin:6px 0;font-size:14px}label{display:block;text-align:left;margin-top:14px;font-weight:bold;font-size:14px}input{width:100%;padding:10px;border:1px solid #ddd;border-radius:5px;margin-top:5px;box-sizing:border-box}.update-btn{width:100%;background:#0f766e;color:white;border:none;padding:12px;border-radius:5px;margin-top:20px;cursor:pointer;font-size:15px}.back-btn{display:block;text-align:center;background:#e9ecef;color:#333;text-decoration:none;padding:11px;border-radius:5px;margin-top:10px}.error{background:#ffe0e0;color:#c00;padding:10px;border-radius:5px;text-align:left}.success{background:#d4edda;color:#155724;padding:10px;border-radius:5px;text-align:left}
</style></head>
<body>
<div class="container">
<h2>My Profile</h2>
<img src="<?php echo $pic; ?>" class="pic">
<div class="name"><?php echo $user['Username']; ?> | <?php echo $user['role']; ?></div>

<div class="info">
<p><b>User ID:</b> <?php echo $user['user_id']; ?></p>
<p><b>Username:</b> <?php echo $user['Username']; ?></p>
<p><b>Role:</b> <?php echo $user['role']; ?></p>
</div>

<?php if($message!="") echo "<div class='$msg_type'>$message</div>"; ?>

<form method="POST" enctype="multipart/form-data" action="admin_profile_page.php">
<label>Add Profile Picture:</label><input type="file" name="profile_image" accept="image/*">
<label>Email Address (Change email):</label><input type="email" name="email" value="<?php echo $user['email']; ?>" required>
<label>Current Password (Your current password):</label><input type="password" name="current_password" placeholder="Current password" required>
<label>New Password (Change password):</label><input type="password" name="new_password" placeholder="Leave empty if you don't want to change">
<label>Confirm New Password:</label><input type="password" name="confirm_password" placeholder="Confirm new password">
<button type="submit" name="update" class="update-btn">Update Profile</button>
<a href="admin_dashboard.php" class="back-btn">Back to Dashboard</a>
</form>
</div></body></html>