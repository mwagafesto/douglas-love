<?php
session_start();      // Start session (required to access session variables)
session_unset();      // Unset all session variables
session_destroy();    // Destroy the session
header("Location: index.php"); // Redirect to home page
exit;
?>
