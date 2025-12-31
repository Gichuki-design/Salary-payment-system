<?php
session_start(); // Start session

// Destroy all session data
session_unset();
session_destroy();

// Redirect to login page (change filename if yours is different)
header("Location: index.php");
exit();
?>
