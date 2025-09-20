<?php
session_start();
include("db_connect.php");

// Enable errors to see what's happening
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);
    
    echo "Trying: Username='$user', Password='$pass'<br>";
    
    $stmt = $conn->prepare("SELECT * FROM interns WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $user, $pass);
    $stmt->execute();
    $result = $stmt->get_result();
    
/*     if ($result->num_rows == 1) {
        $_SESSION['username'] = $user;
        header("Location: dashboard.php");
        exit();
    } else {
        echo "<p style='color:red;'>Login failed. Check credentials.</p>";
        // Debug: show all users in database
        $all = $conn->query("SELECT username, password FROM interns");
        while ($row = $all->fetch_assoc()) {
            echo "DB: " . $row['username'] . " - " . $row['password'] . "<br>";
        }
    } */
   if ($result->num_rows == 1) {
    $_SESSION['username'] = $user;
    $_SESSION['login_time'] = date('Y-m-d H:i:s'); // Add this line
    header("Location: dashboard.php");
    exit();
} else {
    echo "<p style='color:red;'>Login failed. Check credentials.</p>";
    // Debug: show all users in database
    $all = $conn->query("SELECT username, password FROM interns");
        while ($row = $all->fetch_assoc()) {
            echo "DB: " . $row['username'] . " - " . $row['password'] . "<br>";
        }
}
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>User Login</title>
    <link rel="stylesheet" href="main.css" />
    <style>

      /* Override for login page only */
body .profile-background main .d-flex {
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    min-height: 100vh;
}

/* Override the grid container for login */
.grid-container {
    display: block !important; /* Remove grid for login */
    max-width: none !important;
    margin-top: 0 !important;
}

/* Make the card larger */
.profile-card {
    width: 500px !important; /* Increase width */
    padding: 40px !important; /* Increase padding */
    margin: 0 auto !important; /* Center horizontally */
}

/* Adjust the image size */
.profile-img {
    width: 150px !important;
    height: 150px !important;
    padding-left: 0 !important;
    margin-top: 0 !important;
}

/* Center the form elements */
.profile-card-body form {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 15px;
}

.profile-card-body form input {
    width: 80% !important;
    padding: 12px !important;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 1em;
}

.profile-card-body form button {
    padding: 12px 30px !important;
    background-color: blueviolet !important;
    color: white !important;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 1.1em;
}

.profile-card-body form button:hover {
    background-color: darkviolet !important;
}
    </style>
  </head>
  <body>
    <div class="profile-background">
      <!-- Wavy background at the top -->
      <svg viewBox="0 0 1440 320" class="wave">
        <path
          fill="#8A2BE2"
          d="M0,192 C480,280 960,100 1440,192 L1440,0 L0,0 Z"
        ></path>
      </svg>

      <main>
        <nav class="profile-navbar">
          <!--  <h2>Standardstack</h2> -->
        </nav>
       <div class="d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card text-center profile-card">
        <!-- <img src="img/login-icon-vector.jpg" class="profile-img mx-auto d-block" alt="Profile Picture"/> -->
         <!-- <img src="img/login-icon-vector.jpg" class="profile-img mx-auto d-block" alt="Profile Picture"/> -->
<!-- <div style="width: 150px; height: 150px; background: #8A2BE2; border-radius: 50%; margin: 0 auto; display: flex; align-items: center; justify-content: center; color: white; font-size: 2em;">👤</div> -->
 <div>  <img
                src="img/login-icon-vector.jpg"
                class="profile-img mx-auto d-block"
                alt="Profile Picture"
              /></div>
        <div class="profile-card-body">
            <h5 class="card-title">Login</h5>
            <form action="index.php" method="POST">
                <input type="text" name="username" placeholder="Enter Username:" required />
                <input type="password" name="password" placeholder="Enter Password:" required />
                <button type="submit">Login</button>
            </form>
        </div>
    </div>
</div>
      </main>
    </div>
  </body>
</html>
