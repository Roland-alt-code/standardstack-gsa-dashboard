<?php
$servername = "sql200.byetcluster.com";
$db_username = "if0_39916743";
$db_password = "PNpFTU1rDP1M1P";
$dbname = "if0_39916743_standard_db";
$port = 3306;

$conn = new mysqli($servername, $db_username, $db_password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Database connected successfully!<br>";
    
    // Test if tables exist
    $result = $conn->query("SHOW TABLES");
    if ($result) {
        echo "Tables in database:<br>";
        while ($row = $result->fetch_array()) {
            echo "- " . $row[0] . "<br>";
        }
    }
    
    // Test users table
    $user_check = $conn->query("SELECT COUNT(*) as count FROM interns");
    if ($user_check) {
        $count = $user_check->fetch_assoc();
        echo "Found " . $count['count'] . " users in interns table<br>";
    }
}

$conn->close();
?>