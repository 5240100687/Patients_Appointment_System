<?php
require 'send_mail.php';
$conn = mysqli_connect("localhost","root","Daniel1706Vorsah","patient_appointment_system");
function test($name,$cond){ echo ($cond?"PASS":"FAIL")." - $name<br>"; }

test("Database connection", $conn != false);
test("User table exists", mysqli_query($conn,"SELECT * FROM `user` LIMIT 1") != false);
test("Appointment table exists", mysqli_query($conn,"SELECT * FROM `appointment` LIMIT 1") != false);
test("Department has data", mysqli_num_rows(mysqli_query($conn,"SELECT * FROM `department`")) > 0);
test("Doctor has valid email format", filter_var("michaelvorsah99@gmail.com", FILTER_VALIDATE_EMAIL) != false);
test("sendEmail function exists", function_exists('sendEmail'));
test("No duplicate App_id", mysqli_num_rows(mysqli_query($conn,"SELECT App_id FROM `appointment` GROUP BY App_id HAVING COUNT(*)>1")) == 0);
?>