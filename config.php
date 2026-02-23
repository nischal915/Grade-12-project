<?php
session_start();
$conn = new mysqli("localhost","root","","library_db");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

// Function to check role
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role']=='admin';
}

function isStudent() {
    return isset($_SESSION['role']) && $_SESSION['role']=='student';
}
?>