<?php include 'view_patients.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>My Patients</title>
    <style>
        body { font-family: 'Segoe UI', Arial; background: #eef2f7; padding: 20px; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        h2 { color: #0f766e; text-align: center; }
        .search-box { text-align: center; margin: 15px 0; }
        .search-box input { padding: 9px; width: 300px; border: 1px solid #ccc; border-radius: 20px; }
        .search-box button { padding: 9px 18px; background: #0f766e; color: white; border: none; border-radius: 20px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 11px; border: 1px solid #ddd; text-align: center; font-size: 13px; }
        th { background: #0f766e; color: white; }
        .pic { width: 45px; height: 45px; border-radius: 50%; object-fit: cover; }
        .letter { width: 45px; height: 45px; border-radius: 50%; background: #0f766e; color: white; font-size: 20px; display: flex; align-items: center; justify-content: center; margin: auto; }
        .btn { padding: 6px 10px; border-radius: 5px; text-decoration: none; color: white; font-size: 12px; display: inline-block; margin: 2px; }
        .btn-record { background: #2196f3; }
        .btn-pres { background: #4caf50; }
        .btn-app { background: #ff9800; }
        .badge { background: #ff9800; color: white; padding: 2px 7px; border-radius: 10px; font-size: 11px; }
    </style>
</head>
<body>

<div class="container">
    <h2>👥 My Patients</h2>
    <p style="text-align:center; color:#666;">Doctor ID: <?php echo $doctor_id; ?> | Total Patients: <?php echo count($patients); ?></p>

    <form method="GET" class="search-box">
        <input type="text" name="search" placeholder="Search by patient name..." value="<?php echo $search; ?>">
        <button type="submit">Search</button>
        <?php if ($search != "") { echo '<a href="view_patients_page.php" style="margin-left:10px;">Clear</a>'; } ?>
    </form>

    <?php if (empty($patients)) { ?>
        <p style="text-align:center;">No patients yet.<br>No one has booked with you yet.</p>
    <?php } else { ?>
    <table>
        <tr>
            <th>Photo</th>
            <th>Patient Name</th>
            <th>Email</th>
            <th>Total Visits</th>
            <th>Last Visit</th>
            <th>Pending</th>
            <th>Action</th>
        </tr>
        <?php foreach ($patients as $p) { ?>
        <tr>
            <td>
                <?php if ($p['profile_image'] != "" && file_exists($p['profile_image'])) { ?>
                    <img src="<?php echo $p['profile_image']; ?>" class="pic">
                <?php } else { ?>
                    <div class="letter"><?php echo strtoupper(substr($p['patient_name'], 0, 1)); ?></div>
                <?php } ?>
            </td>
            <td><b><?php echo $p['patient_name']; ?></b><br><small><?php echo $p['Patient_id']; ?></small></td>
            <td><?php echo $p['patient_email']; ?></td>
            <td><?php echo $p['total_appointments']; ?></td>
            <td><?php echo $p['last_visit']; ?></td>
            <td>
                <?php if ($p['pending_count'] > 0) { echo "<span class='badge'>".$p['pending_count']." Pending</span>"; } else { echo "-"; } ?>
            </td>
            <td>
                <a href="doctor_appointments_page.php?filter=All" class="btn btn-app">Appointments</a>
                <a href="dr_medical_record_page.php" class="btn btn-record">+ Record</a>
                <a href="create_prescription_page.php" class="btn btn-pres">+ Prescription</a>
            </td>
        </tr>
        <?php } ?>
    </table>
    <?php } ?>

    <p style="text-align:center; margin-top:15px;"><a href="doctor_dashboard.php">Back to Dashboard</a></p>
</div>

</body>
</html>
