<?php include 'doctor_profile.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>My Profile - Doctor</title>
    <style>
        body { font-family: 'Segoe UI', Arial; background: #eef2f7; display: flex; justify-content: center; padding-top: 30px; }
        .box { background: white; padding: 30px; width: 450px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); text-align: center; }
        h2 { color: #0f766e; }
        .profile-pic { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 3px solid #0f766e; }
        .default-pic { width: 120px; height: 120px; border-radius: 50%; background: #0f766e; color: white; font-size: 45px; line-height: 120px; margin: auto; }
        label { font-weight: bold; display: block; text-align: left; margin-top: 10px; }
        input { width: 100%; padding: 10px; margin: 5px 0 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #0f766e; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; margin-top: 10px; }
        button:hover { background: #0c5a54; }
        .msg { background: #e8f5e9; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
        .info { text-align: left; background: #f9f9f9; padding: 10px; border-radius: 5px; font-size: 14px; }
    </style>
</head>
<body>
<div class="box">
    <h2>My Profile - Doctor</h2>
    <?php if ($message != "") { echo "<div class='msg'><b>$message</b></div>"; } ?>

    <?php if (!empty($user_data['profile_image']) && file_exists($user_data['profile_image'])) { ?>
        <img src="<?php echo $user_data['profile_image']; ?>" class="profile-pic">
    <?php } else { ?>
        <div class="default-pic">Dr</div>
    <?php } ?>
    <p><b>Dr. <?php echo $user_data['Username']; ?></b> | <?php echo $user_data['role']; ?></p>

    <div class="info">
        <p><b>Doctor ID:</b> <?php echo $doctor_id; ?></p>
        <p><b>User ID:</b> <?php echo $user_data['user_id']; ?></p>
        <p><b>Username:</b> <?php echo $user_data['Username']; ?></p>
        <p><b>Department:</b> <?php echo !empty($doctor_data['dept_name']) ? $doctor_data['dept_name'] . " (" . $doctor_data['dept_id'] . ")" : "Not Assigned"; ?></p>
        <p><b>Contact:</b> <?php echo !empty($doctor_data['phone']) ? $doctor_data['phone'] : "Not Set"; ?></p>
    </div>

    <form method="POST" enctype="multipart/form-data">
        <label>Change Profile Picture:</label>
        <input type="file" name="profile_image" accept="image/*">

        <label>Email Address(you can change):</label>
        <input type="email" name="email" value="<?php echo $user_data['email']; ?>" required>

        <label>Specialization(you can change):</label>
        <input type="text" name="specialization" value="<?php echo $doctor_data['specialization']; ?>" placeholder="e.g. General, Cardiology...">

        <label>Qualification(you can change):</label>
        <input type="text" name="qualification" value="<?php echo $doctor_data['qualification']; ?>" placeholder="e.g. MD, MBBS...">

        <label>Contact / Phone Number(you can change):</label>
        <input type="text" name="phone" value="<?php echo isset($doctor_data['phone']) ? $doctor_data['phone'] : ''; ?>" placeholder="e.g. 0551234567">

        <label>Current Password (only if changing password):</label>
        <input type="password" name="current_password" placeholder="Leave empty if not changing password">

        <label>New Password</label>
        <input type="password" name="new_password" placeholder="New password">

        <label>Confirm New Password</label>
        <input type="password" name="confirm_password" placeholder="Confirm new password">

        <button type="submit" name="update_profile">Update Profile</button>
    </form>

    <p style="margin-top:15px;"><a href="doctor_dashboard.php">Back to Dashboard</a></p>
</div>
</body>
</html>
