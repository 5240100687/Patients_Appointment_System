<?php include 'view_prescription.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>My Prescriptions</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; padding: 20px; }
        .container { max-width: 950px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 0 10px #ccc; }
        h2 { text-align: center; color: #2a7ae2; }
        .app-box { border: 1px solid #2a7ae2; border-radius: 8px; margin-bottom: 20px; overflow: hidden; }
        .app-header { background: #2a7ae2; color: white; padding: 12px 15px; }
        .app-header b { font-size: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; font-size: 14px; }
        th { background: #f2f2f2; }
        .back { text-align: center; margin-top: 15px; }
    </style>
</head>
<body>

<div class="container">
    <h2>My Prescriptions</h2>

    <?php if ($filter_App_id != "") { ?>
        <p style="text-align:center;">Showing prescriptions for Appointment <b><?php echo $filter_App_id; ?></b> | <a href="view_prescription_page.php">Show All</a></p>
    <?php } ?>

    <?php if (empty($prescriptions)) { ?>
        <p style="text-align:center;">You have no prescriptions yet.<br>
        Prescriptions will appear here after your doctor creates one for your appointment.</p>
    <?php } else { 
        // Group prescriptions by Appointment
        $current_App = "";
        foreach ($prescriptions as $p) {
            if ($current_App != $p['App_id']) {
                if ($current_App != "") { echo "</table></div>"; }
                $current_App = $p['App_id'];
    ?>
                <div class="app-box">
                    <div class="app-header">
                        <b>Appointment: <?php echo $p['App_id']; ?></b> - <?php echo $p['appointment_date']; ?> at <?php echo $p['appointment_time']; ?><br>
                        Doctor: Dr. <?php echo $p['doctor_name']; ?> | Reason: <?php echo $p['Reason']; ?> | Diagnosis: <?php echo $p['diagnosis']; ?> | Status: <?php echo $p['Status']; ?>
                    </div>
                    <table>
                        <tr>
                            <th>Medicine</th>
                            <th>Dosage</th>
                            <th>Duration</th>
                            <th>Instructions</th>
                        </tr>
    <?php } ?>
                        <tr>
                            <td><b><?php echo $p['medicine_name']; ?></b></td>
                            <td><?php echo $p['dosage']; ?></td>
                            <td><?php echo $p['duration']; ?></td>
                            <td><?php echo $p['instructions']; ?></td>
                        </tr>
    <?php 
        }
        echo "</table></div>"; // Close last box
    } ?>

    <div class="back">
        <a href="view_appointment_page.php">Back to My Appointments</a> | 
        <a href="patient_dashboard.php">Back to Dashboard</a>
    </div>
</div>

</body>
</html>