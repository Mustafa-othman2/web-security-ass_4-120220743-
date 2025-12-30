<?php
session_start();

// user أو admin
$_SESSION['role'] = 'admin'; 

$type = $_GET['type'];

if ($type == 'admin' && $_SESSION['role'] != 'admin') {
    die("Access Denied");
}

if ($type == 'admin') {
    echo "Admin Report";
} else {
    echo "User Report";
}
?>
