<?php include 'create_prescription.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Prescription</title>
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
    <h2>💊 Create Prescription</h2>
    <p style="text-align:center; color:#666;">Doctor ID: <?php echo $doctor_id; ?></p>

    <?php if ($message != "") { echo "<div class='msg'><b>$message</b></div>"; } ?>

    <?php if (empty($records)) { ?>
        <p style="text-align:center;">No Medical Records yet.<br>Create a Medical Record first, then prescribe.</p>
        <p style="text-align:center;"><a href="create_medical_record_page.php">Go to Medical Record</a></p>
    <?php } else { ?>

    <form method="POST">
        <label>Select Medical Record (Patient + Appointment):</label>
        <select name="record_id" required>
            <option value="">-- Select Record --</option>
            <?php foreach ($records as $r) { 
                $selected = ($selected_record_id == $r['record_id']) ? "selected" : "";
            ?>
                <option value="<?php echo $r['record_id']; ?>" <?php echo $selected; ?>>
                    <?php echo $r['record_id']; ?> - <?php echo $r['patient_name']; ?> - <?php echo $r['App_id']; ?> - <?php echo $r['diagnosis']; ?>
                </option>
            <?php } ?>
        </select>

        <label>Medicine Name:</label>
        <input type="text" name="medicine_name" placeholder="e.g. Paracetamol, Amoxicillin..." required>

        <label>Dosage:</label>
        <input type="text" name="dosage" placeholder="e.g. 500mg, 1 tablet, 10ml..." required>

        <label>Duration:</label>
        <input type="text" name="duration" placeholder="e.g. 5 days, 1 week, 2 weeks..." required>

        <label>Instructions:</label>
        <textarea name="instructions" rows="3" placeholder="e.g. Take 1 tablet twice daily after food..." required></textarea>

        <button type="submit" name="create_prescription">Create Prescription</button>
    </form>

    <?php } ?>

    <p style="text-align:center; margin-top:15px;">
        <a href="doctor_appointments_page.php">Back to My Appointments</a> | 
        <a href="doctor_dashboard.php">Back to Dashboard</a>
    </p>
</div>

</body>
</html>
