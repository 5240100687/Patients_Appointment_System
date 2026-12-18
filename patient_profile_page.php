<?php include 'patient_profile.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; display: flex; justify-content: center; padding-top: 30px; }
        .box { background: white; padding: 30px; width: 420px; border-radius: 10px; box-shadow: 0 0 10px #ccc; text-align: center; }
        h2 { color: #2a7ae2; }
        .profile-pic { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 3px solid #2a7ae2; }
        .default-pic { width: 120px; height: 120px; border-radius: 50%; background: #2a7ae2; color: white; font-size: 50px; line-height: 120px; margin: auto; }
        label { font-weight: bold; display: block; text-align: left; margin-top: 10px; }
        input { width: 100%; padding: 10px; margin: 5px 0 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        input[readonly] { background: #eee; }
        button { width: 100%; padding: 12px; background: #2a7ae2; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; margin-top: 10px; }
        button:hover { background: #1a5fc1; }
        .msg { background: #e8f5e9; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
        .info { text-align: left; background: #f9f9f9; padding: 10px; border-radius: 5px; }
    </style>
</head>
<body>

<div class="box">
    <h2>My Profile</h2>

    <?php if ($message != "") { echo "<div class='msg'><b>$message</b></div>"; } ?>

    <!-- Show current picture or first letter -->
    <?php if ($user_data['profile_image'] != "" && file_exists($user_data['profile_image'])) { ?>
        <img src="<?php echo $user_data['profile_image']; ?>" class="profile-pic">
    <?php } else { ?>
        <div class="default-pic"><?php echo strtoupper(substr($user_data['Username'], 0, 1)); ?></div>
    <?php } ?>
    <p><b><?php echo $user_data['Username']; ?></b> | <?php echo $user_data['role']; ?></p>

    <div class="info">
        <p><b>User ID:</b> <?php echo $user_data['user_id']; ?></p>
        <p><b>Username:</b> <?php echo $user_data['Username']; ?></p>
        <p><b>Role:</b> <?php echo $user_data['role']; ?></p>
    </div>

    <form method="POST" enctype="multipart/form-data">
        <label>Add Profile Picture:</label>
        <input type="file" name="profile_image" accept="image/*">

        <label>Email Address (Change email):</label>
        <input type="email" name="email" value="<?php echo $user_data['email']; ?>" required>

        <label>Current Password (Your current password):</label>
        <input type="password" name="current_password" placeholder="Enter current password" required>

        <label>New Password (Change password):</label>
        <input type="password" name="new_password" placeholder="New password">

        <label>Confirm New Password:</label>
        <input type="password" name="confirm_password" placeholder="Confirm new password">

        <button type="submit" name="update_profile">Update Profile</button>
    </form>

    <p style="margin-top:15px;"><a href="patient_dashboard.php">Back to Dashboard</a></p>
</div>

</body>
</html>