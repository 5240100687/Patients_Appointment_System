<?php
include "add_user.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add User</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial;
            background: #eef2f7;
            padding: 20px;
        }
        .container {
            max-width: 500px;
            margin: auto;
        }
        .header {
            background: white;
            padding: 20px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }
        .header h2 {
            color: #0f766e;
            margin: 0;
        }
        .btn {
            padding: 9px 16px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            font-size: 14px;
        }
        .btn-teal {
            background: #0f766e;
        }
        .panel {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-top: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }
        label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
            font-size: 14px;
        }
        input,
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-top: 5px;
            box-sizing: border-box;
        }
        .submit-btn {
            width: 100%;
            background: #4caf50;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 5px;
            margin-top: 20px;
            cursor: pointer;
            font-size: 15px;
        }
        .error {
            background: #ffe0e0;
            color: #c00;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Add New User</h2>
            <a href="manage_users_page.php" class="btn btn-teal">Back</a>
        </div>

        <div class="panel">
            <?php
            if ($message != "") {
                echo "<div class='error'>$message</div>";
            }
            ?>

            <form method="POST" action="add_user_page.php">
                <label>Username</label>
                <input type="text" name="username" required placeholder="e.g. john_doe">

                <label>Email</label>
                <input type="email" name="email" required placeholder="e.g. john@gmail.com">

                <label>Password</label>
                <input type="password" name="password" required>

                <label>Role</label>
                <select name="role" required>
                    <option value="">-- Select Role --</option>
                    <option value="Admin">Admin</option>
                    <option value="Doctor">Doctor</option>
                    <option value="Patient">Patient</option>
                </select>

                <button type="submit" name="add_user" class="submit-btn">Add User</button>
            </form>
        </div>
    </div>
</body>
</html>