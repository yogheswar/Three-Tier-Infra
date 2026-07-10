<?php

// Start Session
session_start();

// Remove All Session Variables
session_unset();

// Destroy Session
session_destroy();

// Redirect to Login Page
header("Location: ../frontend/index.html");

exit();

?>