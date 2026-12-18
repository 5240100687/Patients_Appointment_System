<?php include "edit_user.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <style>
        body { font-family: 'Segoe UI', Arial; background: #eef2f7; padding: 20px; }
        .container { max-width: 500px; margin: auto; }
        .header { background: white; padding: 20px; border-radius: 12px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .header h2 { color: #0f766e; margin: 0; }
        .btn { padding: 9px 16px; border-radius: 5px; text-decoration: none; color: white; font-size: 14px; }
        .btn-teal { background: #0f766e; }
        .panel { background: white; padding: 25px; border-radius: 12px; margin-top: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        label { display: block; margin-top: 12px; font-weight: bold; font-size: 14px; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; margin-top: 5px; box-sizing: border-box; }
        .submit-btn { width: 100%; background: #ff9800; color: white; border: none; padding: 12px; border-radius: 5px; margin-top: 20px; cursor: pointer; font-size: 15px; }
        .error { background: #ffe0e0; color: #c00; padding: 10px; border-radius: 5px; margin-bottom: 10px; }
        small { color: #888; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>Edit User</h2>
        <a href="manage_users_page.php" class="btn btn-teal">Back</a>
    </div>

    <div class="panel">
        <?php if ($message != "") { echo "<div class='error'>$message</div>"; } ?>

        <form method="POST" action="edit_user_page.php?id=<?php echo $user['user_id']; ?>">
            <label>Username</label>
            <input type="text" name="username" required value="<?php echo $user['Username']; ?>">

            <label>Email</label>
            <input type="email" name="email" required value="<?php echo $user['email']; ?>">

            <label>Password <small>(Leave blank to keep old password)</small></label>
            <input type="password" name="password" placeholder="New password or leave blank">

            <label>Role</label>
            <select name="role" required>
                <option value="Admin" <?php if($user['role']=='Admin') echo 'selected'; ?>>Admin</option>
                <option value="Doctor" <?php if($user['role']=='Doctor') echo 'selected'; ?>>Doctor</option>
                <option value="Patient" <?php if($user['role']=='Patient') echo 'selected'; ?>>Patient</option>
            </select>

            <button type="submit" name="update_user" class="submit-btn">Update User</button>
        </form>
    </div>
</div>
</body>
</html>