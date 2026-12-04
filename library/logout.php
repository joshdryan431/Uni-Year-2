<?php
/**
 * logout.php
 * Ends the user's session and returns them to the login page.
 */
session_start();
$_SESSION = [];       // clear all session data
session_destroy();    // destroy the session itself
header('Location: login.php');
exit;
