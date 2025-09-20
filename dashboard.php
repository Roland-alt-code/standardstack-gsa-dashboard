<?php
session_start();
include("db_connect.php");

// Redirect if not logged in
if (!isset($_SESSION['username'])) {
    header("Location: .php");
    exit();
}

$user = $_SESSION['username'];

// Check database connection status
$db_status = "Connected";
$db_status_class = "success";
if (!$conn) {
    $db_status = "Connection Error";
    $db_status_class = "danger";
}

// Get user information from database
$stmt = $conn->prepare("SELECT * FROM interns WHERE username = ?");
$stmt->bind_param("s", $user);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $intern = $result->fetch_assoc();
    $display_name = $intern['username'];
    $user_department = $intern['department'];
    $user_id = $intern['id'];
} else {
    echo "No data found.";
    exit();
}

// Get session info
$session_id = session_id();
$login_time = $_SESSION['login_time'] ?? date('Y-m-d H:i:s');

// Count total users in database (optional stat)
$total_users_result = $conn->query("SELECT COUNT(*) as total FROM interns");
$total_users = $total_users_result->fetch_assoc()['total'];

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="main.css" />
    <title>StandardStack Dashboard</title>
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
      /* Add some styling for the welcome message */
      .welcome-message {
        background: linear-gradient(135deg, #8A2BE2, #9932CC);
        color: white;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        text-align: center;
        position: relative;
      }
      .user-info {
        font-size: 0.9em;
        opacity: 0.9;
      }
      .logout-btn {
        position: absolute;
        top: 15px;
        right: 20px;
        background: rgba(255,255,255,0.2);
        border: 1px solid white;
        color: white;
        padding: 5px 15px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 0.9em;
      }
      .logout-btn:hover {
        background: rgba(255,255,255,0.3);
        color: white;
        text-decoration: none;
      }
      
      /* Profile card preview styling */
      .profile-preview {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        margin: 10px 0;
        border-left: 4px solid #8A2BE2;
      }
      
      .profile-quick-info {
        margin-bottom: 10px;
        line-height: 1.6;
      }
      
      .profile-status {
        text-align: center;
      }
      
      .badge {
        font-size: 0.8em;
        padding: 5px 10px;
      }
      
      .profile-quick-info i {
        width: 16px;
        color: #8A2BE2;
      }

      /* System status styling */
      .system-status {
        background: white;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 20px;
      }

      .status-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 8px 0;
        padding: 5px 0;
        border-bottom: 1px solid #f1f3f4;
      }

      .status-item:last-child {
        border-bottom: none;
      }

      .status-label {
        font-weight: 500;
        color: #495057;
      }

      .db-status-indicator {
        position: absolute;
        top: 10px;
        left: 20px;
        background: rgba(255,255,255,0.9);
        padding: 5px 10px;
        border-radius: 15px;
        font-size: 0.8em;
        font-weight: bold;
      }
    </style>
  </head>
  <body class="body">
    <main>
      <!-- Navbar -->
      <nav class="navbar" style="position: relative;">
        <h2 class="nav-title1">StandardStack Dashboard</h2>
        <a href="logout.php" class="logout-btn">
          <i class="bi bi-box-arrow-right"></i> Logout
        </a>
      </nav>

      <!-- Welcome Message -->
      <div class="grid-container">
        <div class="welcome-message">
          <!-- Database Status Indicator -->
          <div class="db-status-indicator text-<?php echo $db_status_class; ?>">
            <i class="bi bi-database-fill"></i> DB: <?php echo $db_status; ?>
          </div>
          
          <h4><i class="bi bi-person-check-fill"></i> Welcome back, <?php echo htmlspecialchars($display_name); ?>!</h4>
          <div class="user-info">
            Department: <?php echo htmlspecialchars($user_department); ?> | 
            User ID: #<?php echo htmlspecialchars($user_id); ?> |
            Session: Active
          </div>
        </div>

        <!-- System Status Panel -->
        <div class="system-status">
          <h6><i class="bi bi-info-circle-fill text-primary"></i> Session Information</h6>
          <div class="status-item">
            <span class="status-label">Database Status:</span>
            <span class="badge bg-<?php echo $db_status_class; ?>">
              <i class="bi bi-database"></i> <?php echo $db_status; ?>
            </span>
          </div>
          <div class="status-item">
            <span class="status-label">Session ID:</span>
            <span class="text-muted"><?php echo substr($session_id, 0, 16); ?>...</span>
          </div>
          <div class="status-item">
            <span class="status-label">Login Status:</span>
            <span class="badge bg-success">
              <i class="bi bi-check-circle"></i> Authenticated
            </span>
          </div>
          <div class="status-item">
            <span class="status-label">Total System Users:</span>
            <span class="badge bg-info"><?php echo $total_users; ?> users</span>
          </div>
        </div>

        <!-- Grid Section -->
        <div class="card border-secondary mb-3">
          <div class="card-body text-secondary">
            <h5 class="card-title">
              <i class="bi bi-person-circle"></i> PROFILE
            </h5>
            <div class="profile-preview">
              <div class="profile-quick-info">
                <small class="text-muted">
                  <i class="bi bi-person-badge"></i> <strong><?php echo htmlspecialchars($intern['username']); ?></strong><br>
                  <i class="bi bi-envelope"></i> <?php echo htmlspecialchars($intern['email']); ?><br>
                  <i class="bi bi-building"></i> <?php echo htmlspecialchars($intern['department']); ?>
                </small>
              </div>
              <div class="profile-status">
                <span class="badge bg-success">
                  <i class="bi bi-check-circle"></i> Active Session
                </span>
              </div>
            </div>
            <a href="profile.php" class="btn btn-primary mt-2">View Full Profile</a>
          </div>
        </div>

        <div class="card border-secondary mb-3">
          <div class="card-body text-secondary">
            <h5 class="card-title">
              <i class="bi bi-bell-fill"></i> ANNOUNCEMENTS
            </h5>
            <p class="card-text">Browse Latest Announcements</p>
            <a href="announcements.php" class="btn btn-primary">View Info</a>
          </div>
        </div>

        <div class="card border-secondary mb-3">
          <div class="card-body text-secondary">
            <h5 class="card-title">
              <i class="bi bi-people-fill"></i> DIRECTORY
            </h5>
            <p class="card-text">Open Staff Directory</p>
            <a href="directory.php" class="btn btn-primary">View Info</a>
          </div>
        </div>

        <div class="card border-secondary mb-3">
          <div class="card-body text-secondary">
            <h5 class="card-title">
              <i class="bi bi-info-circle-fill"></i> ABOUT GSA
            </h5>
            <p class="card-text">Learn About GSA</p>
            <a href="https://gsa.gov.gh/about/" class="btn btn-primary"
              >Learn More</a
            >
          </div>
        </div>
      </div>

      <footer>
        <p class="footer-section">
          &copy; 2025 StandardStack. All rights reserved.
        </p>
      </footer>
    </main>
  </body>
</html>