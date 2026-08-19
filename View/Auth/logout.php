<?php
require __DIR__ . '/../../vendor/autoload.php';
session_start();

use Helper\HTTP;

// Unset all session variables
$_SESSION = [];
session_destroy();
// Redirect to login page (or homepage)
HTTP::redirect("View/Auth/login.php");
exit;
