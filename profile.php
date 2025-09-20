<?php
session_start();
include("db_connect.php");

// Redirect if not logged in
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$user = $_SESSION['username'];

// Get user information from database
$stmt = $conn->prepare("SELECT * FROM interns WHERE username = ?");
$stmt->bind_param("s", $user);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $intern = $result->fetch_assoc();
} else {
    echo "No data found.";
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>User Profile - StandardStack</title>
    <link rel="stylesheet" href="main.css" />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
    />
    <style>
      /* Profile page specific styles */
      body .profile-background main .d-flex {
          display: flex !important;
          justify-content: center !important;
          align-items: center !important;
          min-height: 100vh;
      }

      .profile-card {
          width: 500px !important;
          padding: 40px !important;
          margin: 0 auto !important;
          border-radius: 15px;
          box-shadow: 0 8px 25px rgba(0,0,0,0.1);
      }

      .profile-img {
          width: 150px !important;
          height: 150px !important;
          border-radius: 50%;
          border: 4px solid #8A2BE2;
          padding: 5px;
          background: white;
      }

      .profile-info {
          margin: 20px 0;
      }

      .profile-field {
          margin: 15px 0;
          padding: 12px;
          background: #f8f9fa;
          border: 1px solid #dee2e6;
          border-radius: 8px;
          font-size: 1em;
      }

      .profile-field label {
          font-weight: bold;
          color: #8A2BE2;
          display: block;
          margin-bottom: 5px;
          font-size: 0.9em;
      }

      .profile-field span {
          color: #333;
          font-size: 1.1em;
      }

      .profile-actions {
          margin-top: 30px;
          display: flex;
          gap: 15px;
          justify-content: center;
      }

      .btn-dashboard {
          background: linear-gradient(135deg, #8A2BE2, #9932CC);
          color: white;
          padding: 12px 25px;
          border: none;
          border-radius: 8px;
          text-decoration: none;
          font-weight: bold;
          transition: all 0.3s ease;
      }

      .btn-dashboard:hover {
          transform: translateY(-2px);
          box-shadow: 0 4px 15px rgba(138, 43, 226, 0.3);
          color: white;
          text-decoration: none;
      }

      .btn-logout {
          background: #dc3545;
          color: white;
          padding: 12px 25px;
          border: none;
          border-radius: 8px;
          text-decoration: none;
          transition: all 0.3s ease;
      }

      .btn-logout:hover {
          background: #c82333;
          color: white;
          text-decoration: none;
      }

      .login-status {
          background: linear-gradient(135deg, #28a745, #20c997);
          color: white;
          padding: 10px;
          border-radius: 8px;
          text-align: center;
          margin-bottom: 20px;
          font-size: 0.9em;
      }

      .profile-header {
          text-align: center;
          margin-bottom: 20px;
      }

      .profile-header h3 {
          color: #8A2BE2;
          margin-bottom: 5px;
      }

      .profile-header p {
          color: #6c757d;
          margin: 0;
      }
    </style>
  </head>
  <body>
    <div class="profile-background">
      <svg viewBox="0 0 1440 320" class="wave">
        <path
          fill="#8A2BE2"
          d="M0,192 C480,280 960,100 1440,192 L1440,0 L0,0 Z"
        ></path>
      </svg>

      <main>
        <div
          class="d-flex justify-content-center align-items-center"
          style="min-height: 100vh"
        >
          <div class="card text-center profile-card">
            <!-- Login Status Banner -->
            <div class="login-status">
              <i class="bi bi-check-circle-fill"></i>
              Successfully logged in to StandardStack Dashboard
            </div>

            <!-- Profile Header -->
            <div class="profile-header">
              <img
                src="img/download.png"
                class="profile-img mx-auto d-block"
                alt="Profile Picture"
              />
              <h3>User Profile</h3>
              <p>Account Information & Details</p>
            </div>

            <!-- Profile Information -->
            <div class="profile-info">
              <div class="profile-field">
                <label><i class="bi bi-person-fill"></i> Full Name:</label>
                <span><?php echo htmlspecialchars($intern['username']); ?></span>
              </div>

              <div class="profile-field">
                <label><i class="bi bi-envelope-fill"></i> Email Address:</label>
                <span><?php echo htmlspecialchars($intern['email']); ?></span>
              </div>

              <div class="profile-field">
                <label><i class="bi bi-building-fill"></i> Department:</label>
                <span><?php echo htmlspecialchars($intern['department']); ?></span>
              </div>

              <div class="profile-field">
                <label><i class="bi bi-shield-check-fill"></i> User ID:</label>
                <span><?php echo htmlspecialchars($intern['id']); ?></span>
              </div>
            </div>

            <!-- Action Buttons -->
            <div class="profile-actions">
              <a href="dashboard.php" class="btn-dashboard">
                <i class="bi bi-house-door-fill"></i> Back to Dashboard
              </a>
              <a href="logout.php" class="btn-logout">
                <i class="bi bi-box-arrow-right"></i> Logout
              </a>
            </div>
          </div>
        </div>
      </main>
    </div>
  </body>
</html>