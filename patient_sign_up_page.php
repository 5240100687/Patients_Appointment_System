<?php include "patient_sign_up.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Sign Up - Patient Appointment System</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; display: flex; justify-content: center; padding-top: 50px; }
        .box { background: white; padding: 30px; width: 350px; border-radius: 10px; box-shadow: 0 0 10px #ccc; }
        h2 { text-align: center; color: #2a7ae2; }
        label { font-weight: bold; }
        input { width: 100%; padding: 10px; margin: 5px 0 15px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #2a7ae2; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; }
        button:hover { background: #1a5fc1; }
        .msg { background: #e8f5e9; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center; }
        .link { text-align: center; margin-top: 15px;}
        .login-link { text-decoration: none;}
    </style>
</head>
<body>

<div class="box">
    <h2>Create Patient Account</h2>
    <p style="text-align:center; color:#666;">Sign up as a Patient</p>

    <?php if ($message != "") { echo "<div class='msg'><b>$message</b></div>"; } ?>

    <form method="POST">
        <label>Full Name (Username):</label>
        <input type="text" name="Username" placeholder="e.g. Kevin Owusu Ansah" required>

        <label>Email Address:</label>
        <input type="email" name="email" placeholder="e.g. kevin@gmail.com" required>

        <label>Password:</label>
        <input type="password" name="Password" placeholder="Enter password" required>

        <label>Confirm Password:</label>
<input type="password" name="ConfirmPassword" placeholder="Re-enter password" required>

        <button type="submit" name="signup">Sign Up</button>
    </form>

    <div class="link">
        <p>Already have an account?<a class = "login-link" href="login_page.php">Login</a></p>
    </div>
</div>

</body>
</html>