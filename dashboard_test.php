<?php
session_start();
echo "<h1>Dashboard Test</h1>";
echo "Session username: " . (isset($_SESSION['username']) ? $_SESSION['username'] : "Not set") . "<br>";
echo "PHP is working on dashboard!<br>";

include("db_connect.php");
if ($conn) {
    echo "Database connected on dashboard!<br>";
}
?>