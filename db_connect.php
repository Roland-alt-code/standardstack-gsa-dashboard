<?php
/* $servername = "localhost";
$db_username = "root";

$db_password = "";
$dbname = "dashboard_db";
$port = 3306;

$conn = new mysqli($servername, $db_username, $db_password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} */
$servername = "sql200.byetcluster.com"; // From your InfinityFree MySQL info
$db_username = "if0_39916743";          // Your MySQL username
$db_password = "PNpFTU1rDP1M1P"; // Your InfinityFree account password
$dbname = "if0_39916743_standard_db";   // Your database name  
$port = 3306; // Keep 3306 – default MySQL port  

$conn = new mysqli($servername, $db_username, $db_password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
