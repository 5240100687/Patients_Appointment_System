<?php include 'dr_medical_record.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Medical Record</title>
    <style>
        body { font-family: 'Segoe UI', Arial; background: #eef2f7; display: flex; justify-content: center; padding-top: 30px; }
        .box { background: white; padding: 30px; width: 480px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        h2 { text-align: center; color: #0f766e; }
        label { font-weight: bold; display: block; margin-top: 10px; }
        input, select, textarea { width: 100%; padding: 10px; margin: 5px 0 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #0f766e; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; margin-top: 10px; }
        button:hover { background: #0c5a54; }
        .msg { background: #e8f5e9; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center; }
    </style>
</head>
<body>

<div class="box">
    <h2>🩺 Create Medical Record</h2>
    <p style="text-align:center; color:#666;">Doctor ID: <?php echo $doctor_id; ?></p>

    <?php if ($message != "") { echo "<div class='msg'><b>$message</b></div>"; } ?>

    <?php if (empty($appointments) && $selected_App_id == "") { ?>
        <p style="text-align:center;">No Completed appointments yet.<br>Complete an appointment first from My Appointments.</p>
    <?php } else { ?>

    <form method="POST">
        <label>Select Appointment (Completed only):</label>
        <select name="App_id" required>
            <option value="">-- Select Appointment --</option>
            <?php foreach ($appointments as $a) { 
                $selected = ($selected_App_id == $a['App_id']) ? "selected" : "";
            ?>
                <option value="<?php echo $a['App_id']; ?>" <?php echo $selected; ?>>
                    <?php echo $a['App_id']; ?> - <?php echo $a['patient_name']; ?> - <?php echo $a['appointment_date']; ?> - <?php echo $a['Reason']; ?>
                </option>
            <?php } ?>
            <?php if ($selected_App_id != "" && empty($appointments)) { ?>
                <option value="<?php echo $selected_App_id; ?>" selected><?php echo $selected_App_id; ?></option>
            <?php } ?>
        </select>

        <label>Diagnosis:</label>
        <input type="text" name="diagnosis" placeholder="e.g. Malaria, Typhoid, Hypertension..." required>

        <label>Doctor's Notes:</label>
        <textarea name="notes" rows="5" placeholder="Write examination findings, advice, follow-up..." required></textarea>

        <button type="submit" name="create_record">Create Medical Record</button>
    </form>

    <?php } ?>

    <p style="text-align:center; margin-top:15px;">
        <a href="doctor_appointments_page.php">Back to My Appointments</a> | 
        <a href="doctor_dashboard.php">Back to Dashboard</a>
    </p>
</div>

</body>
</html>
