<?php include 'register_patient.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Patient Registration</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f3faf5;
            color: #1f2933;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .registration-card {
            width: 100%;
            max-width: 520px;
            background: #ffffff;
            border-radius: 14px;
            border-top: 6px solid #198754;
            box-shadow: 0 10px 30px rgba(25, 135, 84, 0.12);
            padding: 32px;
        }
        .registration-card h2 {
            margin: 0 0 6px;
            color: #198754;
            font-size: 28px;
        }
        .user-id {
            margin: 0 0 22px;
            color: #64748b;
            font-size: 14px;
        }
        .message {
            margin-bottom: 18px;
            padding: 12px 14px;
            border: 1px solid #b7dfc2;
            border-radius: 8px;
            background: #edf8f0;
            color: #146c43;
        }
        label {
            display: block;
            margin: 14px 0 6px;
            font-weight: 600;
            color: #26352d;
        }
        input,
        select {
            width: 100%;
            height: 46px;
            border: 1px solid #cfd9d2;
            border-radius: 8px;
            background: #ffffff;
            padding: 10px 12px;
            font: inherit;
            color: #1f2933;
            outline: none;
        }
        input:focus,
        select:focus {
            border-color: #198754;
            box-shadow: 0 0 0 3px rgba(25, 135, 84, 0.12);
        }
        button {
            width: 100%;
            height: 48px;
            margin-top: 22px;
            border: 0;
            border-radius: 8px;
            background: #198754;
            color: #ffffff;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.2s ease;
        }
        button:hover {
            background: #146c43;
            transform: translateY(-1px);
        }
        .back-link {
            display: inline-block;
            margin-top: 18px;
            color: #198754;
            font-weight: 600;
            text-decoration: none;
        }
        .back-link:hover { text-decoration: underline; }
        @media (max-width: 560px) {
            body { align-items: flex-start; padding: 12px; }
            .registration-card { padding: 24px 18px; }
        }
    </style>
</head>
<body>

<main class="registration-card">
    <h2>Patient Registration</h2>
    <p class="user-id"><b>User ID:</b> <?php echo $user_id; ?></p>

    <?php if ($message != "") { echo "<div class='message'><b>$message</b></div>"; } ?>

    <form method="POST">
        <label for="patient-name">Patient Name:</label>
        <input id="patient-name" type="text" name="Patient_name" value="<?php echo $_SESSION['Username']; ?>" required>

        <label for="gender">Gender:</label>
        <select id="gender" name="Gender" required>
            <option value="">-- Select Gender --</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>

        <label for="dob">Date of Birth (DOB):</label>
        <input id="dob" type="date" name="DOB" required>

        <label for="contact">Contact:</label>
        <input id="contact" type="text" name="Contact" placeholder="e.g. 0241234567" required>

        <label for="residence">Residence:</label>
        <input id="residence" type="text" name="Residence" placeholder="e.g. Kumasi, Ashanti" required>

        <button type="submit" name="register">Register</button>
    </form>

    <a class="back-link" href="patient_dashboard.php">Back to Dashboard</a>
</main>

</body>
</html>
