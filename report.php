<?php
// 
session_start();

// 
if (!isset($_GET['type'])) {
    die("Error: No report type specified.");
}

// 
$report_type = htmlspecialchars($_GET['type'], ENT_QUOTES, 'UTF-8');

// 
if ($report_type == 'admin') {
    // 
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
        die("Access Denied: You do not have permission to view Admin reports.");
    }
    echo "<h1>Welcome to Admin Report</h1>";
} else {
    echo "<h1>Welcome to User Report</h1>";
}
?>