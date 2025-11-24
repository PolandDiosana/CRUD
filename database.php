<?php
// STEP 1: Load config
require_once 'config.php';

// STEP 2: Connect to database
$conn = mysqli_connect($host, $user, $pass, $db);

// STEP 3: Create database if not exists
if (!$conn) {
    $conn = mysqli_connect($host, $user, $pass);
    mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $db");
    mysqli_select_db($conn, $db);
} else {
    mysqli_select_db($conn, $db);
}

// STEP 4: Create table
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS Registration (
    idNum VARCHAR(50) PRIMARY KEY,
    campus VARCHAR(50),
    studFName VARCHAR(50),
    studLName VARCHAR(50),
    amountPaid DECIMAL(10,2),
    attended VARCHAR(10) DEFAULT 'No'
)");
?>
