<?php
require 'send_mail.php';

// Send test to own email
$result = sendEmail('royalcarehospital01@gmail.com', 'Daniel', 'Test Email', '<h2>It works! 🎉</h2><p>If you see this, mailing is working.</p>');

if ($result) echo "Email Sent! Check your inbox / spam.";
else echo "Failed. Check Gmail + App Password.";
?>