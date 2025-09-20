<?php
session_start();
include("db_connect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);
    
    $stmt = $conn->prepare("SELECT * FROM interns WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $user, $pass);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $_SESSION['username'] = $user;
        $_SESSION['login_time'] = date('Y-m-d H:i:s');
        header("Location: dashboard_test.php");
        exit();
    } else {
        echo "Login failed. Try: Roland_Okyere / password123";
    }
}
?>
<form method="POST">
    <input type="text" name="username" placeholder="Username" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Login</button>
</form>