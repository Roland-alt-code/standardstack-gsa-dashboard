<?php
session_start();
echo "PHP is working!<br>";
echo "Session started successfully!<br>";

// Test database connection
include("db_connect.php");
if ($conn) {
    echo "Database connected successfully!<br>";
    
    // Test a simple query
    $result = $conn->query("SELECT COUNT(*) as count FROM interns");
    if ($result) {
        $row = $result->fetch_assoc();
        echo "Found " . $row['count'] . " users in database<br>";
    }
} else {
    echo "Database connection failed<br>";
}
?>