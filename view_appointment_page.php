<?php include 'view_appointment.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>My Appointments</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; padding: 20px; }
        .container { max-width: 950px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 0 10px #ccc; }
        h2 { text-align: center; color: #2a7ae2; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: center; font-size: 14px; }
        th { background: #2a7ae2; color: white; }
        .msg { background: #e8f5e9; padding: 10px; border-radius: 5px; text-align: center; margin-bottom: 15px; }
        input[type="date"], input[type="time"] { padding: 5px; }
        .btn-cancel { background: #e53935; color: white; border: none; padding: 6px 10px; border-radius: 5px; cursor: pointer; }
        .btn-reschedule { background: #ff9800; color: white; border: none; padding: 6px 10px; border-radius: 5px; cursor: pointer; }
        .status-Pending { color: orange; font-weight: bold; }
        .status-Confirmed { color: green; font-weight: bold; }
        .status-Cancelled { color: red; font-weight: bold; }
        .status-Completed { color: blue; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    
<a href="patient_dashboard.php" style="display:inline-block;margin-bottom:15px;padding:8px 16px;background:#6c757d;color:white;text-decoration:none;border-radius:6px;">← Back to Dashboard</a>
<div class="container"><h2>My Appointments</h2></div>
    <?php if ($message != "") { echo "<div class='msg'><b>$message</b></div>"; } ?>

    <?php if (empty($appointments)) { ?>
        <p style="text-align:center;">You have no appointments yet. <a href="book_appointment_page.php">Book One</a></p>
    <?php } else { ?>
    <table>
        <tr>
            <th>Appointment ID</th>
            <th>Doctor Name</th>
            <th>Date</th>
            <th>Time</th>
            <th>Reason</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php foreach ($appointments as $a) { ?>
        <tr>
            <td><?php echo $a['App_id']; ?></td>
            <!-- ONLY NAME IS SHOWN, NO doctor_id -->
            <td>Dr. <?php echo $a['doctor_name'] ? $a['doctor_name'] : 'Not Assigned'; ?></td>
            <td><?php echo $a['appointment_date']; ?></td>
            <td><?php echo $a['appointment_time']; ?></td>
            <td><?php echo $a['Reason']; ?></td>
            <td class="status-<?php echo $a['Status']; ?>"><?php echo $a['Status']; ?></td>
            <td>
        <?php if ($a['Status'] != 'Cancelled' && $a['Status'] != 'Completed') { ?>
        <div style="display:flex; gap:8px; justify-content:center;">
            <!-- Reschedule - Goes to Book Page -->
            <a href="book_appointment_page.php?edit=<?php echo $a['App_id']; ?>" 
               style="background:#ff9800; color:white; padding:7px 12px; border-radius:5px; text-decoration:none;">
               Reschedule
            </a>
            <!-- Cancel - Stays on this page -->
                <form method="POST" onsubmit="return confirm('Are you sure you want to cancel this appointment?');" style="margin:0;">
                    <input type="hidden" name="App_id" value="<?php echo $a['App_id']; ?>">
                    <button type="submit" name="cancel" class="btn-cancel">Cancel</button>
                    <a href="view_prescription_page.php?App_id=<?php echo $a['App_id']; ?>" 
                    style="background:#4caf50; color:white; padding:7px 12px; border-radius:5px; text-decoration:none;">
                    Prescription
                    </a>
                </form>
                </div>
            <?php } else { echo "-"; } ?>
        </tr>
        <?php } ?>
    </table>
    <?php } ?>
</div>

</body>
</html>