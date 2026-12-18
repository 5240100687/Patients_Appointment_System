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

$message = "";
if (isset($_POST['add_department'])) {
    $dept_name = $_POST['dept_name'];
    $description = $_POST['description'];

    // Generate next dept_id: DEPT001, DEPT004 -> DEPT005
    $r = mysqli_query($conn, "SELECT MAX(CAST(SUBSTRING(dept_id, 5) AS UNSIGNED)) AS max_num FROM `department`");
    $row = mysqli_fetch_assoc($r);
    $next_num = ($row['max_num'] ? $row['max_num'] + 1 : 1);
    $dept_id = "DEPT" . str_pad($next_num, 3, "0", STR_PAD_LEFT);

    $sql = "INSERT INTO `department` (dept_id, dept_name, description) VALUES ('$dept_id', '$dept_name', '$description')";
    if (mysqli_query($conn, $sql)) {
        header("Location: manage_department_page.php");
        exit();
    } else {
        $message = "Insert Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Department</title>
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
        }
        .btn-teal {
            background: #0f766e;
        }
        .panel {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-top: 15px;
        }
        label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
            font-size: 14px;
        }
        input,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-top: 5px;
            box-sizing: border-box;
        }
        textarea {
            height: 80px;
            resize: vertical;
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
        }
        .error {
            background: #ffe0e0;
            color: #c00;
            padding: 10px;
            border-radius: 5px;
        }
        .note {
            background: #e0f2f1;
            padding: 10px;
            border-radius: 5px;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Add Department</h2>
            <a href="manage_department_page.php" class="btn btn-teal">Back</a>
        </div>
        <div class="panel">
            <?php if ($message != "") echo "<div class='error'>$message</div>"; ?>
            <div class="note">Dept ID is auto-generated, e.g. next will be DEPT005.</div>
            <form method="POST" action="admin_add_department_page.php">
                <label>Department Name</label>
                <input type="text" name="dept_name" placeholder="e.g. Cardiology" required>
                <label>Description</label>
                <textarea name="description" placeholder="e.g. Heart and blood pressure problems" required></textarea>
                <button type="submit" name="add_department" class="submit-btn">Add Department</button>
            </form>
        </div>
    </div>
</body>
</html>