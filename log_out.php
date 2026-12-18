<?php
session_start();

// Remove all session data
$_SESSION = array();

// Delete the session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Destroy the session
session_destroy();

// Go back to Login page
header("Location: login_page.php");
exit();
?>