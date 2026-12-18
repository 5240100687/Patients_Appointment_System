<?php include 'doctor_appointments.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>My Appointments - Doctor</title>
    <style>
        body { font-family: 'Segoe UI', Arial; background: #eef2f7; padding: 20px; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        h2 { color: #0f766e; text-align: center; }
        .filters { text-align: center; margin: 15px 0; }
        .filters a { padding: 7px 14px; margin: 3px; border-radius: 20px; text-decoration: none; background: #eee; color: #333; font-size: 13px; }
        .filters a.active { background: #0f766e; color: white; }
        .msg { background: #e8f5e9; padding: 10px; border-radius: 5px; text-align: center; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: center; font-size: 13px; }
        th { background: #0f766e; color: white; }
        .btn { padding: 6px 10px; border: none; border-radius: 5px; cursor: pointer; color: white; font-size: 12px; }
        .btn-confirm { background: #2a7ae2; }
        .btn-cancel { background: #e53935; }
        .btn-complete { background: #4caf50; }
        .btn-record { background: #ff9800; color: white; padding: 6px 10px; border-radius: 5px; text-decoration: none; font-size: 12px; }
        .status-Pending { color: orange; font-weight: bold; }
        .status-Confirmed { color: #2a7ae2; font-weight: bold; }
        .status-Cancelled { color: red; font-weight: bold; }
        .status-Completed { color: green; font-weight: bold; }
        .actions { display: flex; gap: 5px; justify-content: center; flex-wrap: wrap; }
    </style>
</head>
<body>

<div class="container">
    <h2>🩺 My Appointments</h2>
    <p style="text-align:center; color:#666;">Doctor ID: <?php echo $doctor_id; ?></p>

    <?php if ($message != "") { echo "<div class='msg'><b>$message</b></div>"; } ?>

    <div class="filters">
        <a href="doctor_appointments_page.php?filter=All" class="<?php echo $filter=='All'?'active':''; ?>">All</a>
        <a href="doctor_appointments_page.php?filter=Pending" class="<?php echo $filter=='Pending'?'active':''; ?>">Pending</a>
        <a href="doctor_appointments_page.php?filter=Confirmed" class="<?php echo $filter=='Confirmed'?'active':''; ?>">Confirmed</a>
        <a href="doctor_appointments_page.php?filter=Completed" class="<?php echo $filter=='Completed'?'active':''; ?>">Completed</a>
        <a href="doctor_appointments_page.php?filter=Cancelled" class="<?php echo $filter=='Cancelled'?'active':''; ?>">Cancelled</a>
    </div>

    <?php if (empty($appointments)) { ?>
        <p style="text-align:center;">No appointments found for this filter.</p>
    <?php } else { ?>
    <table>
        <tr><th>App ID</th><th>Patient Name</th><th>Date</th><th>Time</th><th>Reason</th><th>Status</th><th>Action</th></tr>
        <?php foreach ($appointments as $a) { ?>
        <tr>
            <td><?php echo $a['App_id']; ?></td>
            <td><?php echo $a['patient_name']; ?><br><small><?php echo $a['patient_email']; ?></small></td>
            <td><?php echo $a['appointment_date']; ?></td>
            <td><?php echo $a['appointment_time']; ?></td>
            <td><?php echo $a['Reason']; ?></td>
            <td class="status-<?php echo $a['Status']; ?>"><?php echo $a['Status']; ?></td>
            <td>
                <div class="actions">
                    <?php if ($a['Status'] == 'Pending') { ?>
                        <form method="POST"><input type="hidden" name="App_id" value="<?php echo $a['App_id']; ?>"><button type="submit" name="confirm" class="btn btn-confirm">Confirm</button></form>
                        <form method="POST" onsubmit="return confirm('Cancel this appointment?');"><input type="hidden" name="App_id" value="<?php echo $a['App_id']; ?>"><button type="submit" name="cancel" class="btn btn-cancel">Cancel</button></form>
                    <?php } ?>
                    <?php if ($a['Status'] == 'Confirmed') { ?>
                        <form method="POST"><input type="hidden" name="App_id" value="<?php echo $a['App_id']; ?>"><button type="submit" name="complete" class="btn btn-complete">Complete</button></form>
                        <form method="POST" onsubmit="return confirm('Cancel this appointment?');"><input type="hidden" name="App_id" value="<?php echo $a['App_id']; ?>"><button type="submit" name="cancel" class="btn btn-cancel">Cancel</button></form>
                    <?php } ?>
                    <?php if ($a['Status'] == 'Completed') { ?>
                        <a href="dr_medical_record_page.php?App_id=<?php echo $a['App_id']; ?>" class="btn-record">+ Medical Record</a>
                    <?php } ?>
                    <?php if ($a['Status'] == 'Cancelled') { echo "-"; } ?>
                </div>
            </td>
        </tr>
        <?php } ?>
    </table>
    <?php } ?>

    <p style="text-align:center; margin-top:15px;"><a href="doctor_dashboard.php">Back to Dashboard</a></p>
</div>

</body>
</html>
