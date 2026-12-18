<?php include 'log_in.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Patient Appointment System</title>
    <style>
        body { font-family: 'Segoe UI', Arial; background: #eef2f7; display: flex; justify-content: center; padding-top: 40px; margin: 0; }
        .box { background: white; padding: 30px; width: 400px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); text-align: center; }
        h2 { color: #0f766e; margin-top: 0; }
        p { color: #666; font-size: 14px; }
        label { font-weight: bold; display: block; text-align: left; margin-top: 12px; font-size: 14px; }
        input { width: 100%; padding: 11px; margin: 5px 0 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; font-size: 14px; }
        button { width: 100%; padding: 12px; background: #0f766e; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; margin-top: 10px; }
        button:hover { background: #0c5a54; }
        .msg { background: #ffebee; color: #c62828; padding: 10px; border-radius: 5px; margin-bottom: 10px; font-size: 14px; }
        .msg a { color: #c62828; font-weight: bold; }
        .hint { background: #f9f9f9; padding: 10px; border-radius: 5px; font-size: 12px; color: #666; margin-top: 15px; text-align: left; }
    </style>
</head>
<body>
<div class="box">
    <h2>Login</h2>
    <p>Patient Appointment System</p>

    <?php if ($message != "") { echo "<div class='msg'><b>$message</b></div>"; } ?>

    <form method="POST">
        <label>User ID:</label>
        <input type="text" name="user_id" placeholder="e.g. U001" value="<?php echo isset($_POST['user_id']) ? $_POST['user_id'] : ''; ?>" required>

        <label>Username:</label>
        <input type="text" name="username" placeholder="e.g. daniel vorsah" value="<?php echo isset($_POST['username']) ? $_POST['username'] : ''; ?>" required>

        <label>Password:</label>
        <input type="password" name="password" placeholder="Enter your password" required>

        <button type="submit" name="login">Login</button>
    </form>

    <p>Don't have account? <a href="patient_sign_up_page.php">Sign Up</a></p>

    <div class="hint">
        <b>Test Accounts:</b><br>
        Admin: U001 | daniel vorsah | 123456789<br>
        Doctor: U003 | michael vorsah | 2467890123<br>
        Patient: U002 | Kevin | 123456789
    </div>
</div>
</body>
</html>
