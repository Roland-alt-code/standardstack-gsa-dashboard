<?php
session_start();
include("db_connect.php");

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$current_user = $_SESSION['username'];

// Check if current user is admin
$stmt = $conn->prepare("SELECT role FROM interns WHERE username = ?");
$stmt->bind_param("s", $current_user);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("User not found.");
}

$user_data = $result->fetch_assoc();
if ($user_data['role'] !== 'admin') {
    die("Access Denied. Admin privileges required.");
}

// Handle form submissions
$message = "";
$message_type = "";

// Add new user
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_user'])) {
    $new_username = trim($_POST['new_username']);
    $new_email = trim($_POST['new_email']);
    $new_password = trim($_POST['new_password']);
    $new_department = trim($_POST['new_department']);
    $new_role = $_POST['new_role'];
    
    if (!empty($new_username) && !empty($new_email) && !empty($new_password) && !empty($new_department)) {
        $check_stmt = $conn->prepare("SELECT id FROM interns WHERE username = ? OR email = ?");
        $check_stmt->bind_param("ss", $new_username, $new_email);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $message = "Username or email already exists!";
            $message_type = "danger";
        } else {
            $insert_stmt = $conn->prepare("INSERT INTO interns (username, email, password, department, role) VALUES (?, ?, ?, ?, ?)");
            $insert_stmt->bind_param("sssss", $new_username, $new_email, $new_password, $new_department, $new_role);
            
            if ($insert_stmt->execute()) {
                $message = "User '$new_username' added successfully!";
                $message_type = "success";
            } else {
                $message = "Error adding user: " . $conn->error;
                $message_type = "danger";
            }
        }
    } else {
        $message = "All fields are required!";
        $message_type = "danger";
    }
}

// Add new announcement
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_announcement'])) {
    $announcement_title = trim($_POST['announcement_title']);
    $announcement_content = trim($_POST['announcement_content']);
    
    if (!empty($announcement_title) && !empty($announcement_content)) {
        $stmt = $conn->prepare("INSERT INTO announcements (title, content) VALUES (?, ?)");
        $stmt->bind_param("ss", $announcement_title, $announcement_content);
        
        if ($stmt->execute()) {
            $message = "Announcement added successfully!";
            $message_type = "success";
        } else {
            $message = "Error adding announcement: " . $conn->error;
            $message_type = "danger";
        }
    } else {
        $message = "Title and content are required for announcements!";
        $message_type = "danger";
    }
}

// Delete announcement
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_announcement'])) {
    $announcement_id = $_POST['announcement_id'];
    
    $stmt = $conn->prepare("DELETE FROM announcements WHERE id = ?");
    $stmt->bind_param("i", $announcement_id);
    
    if ($stmt->execute()) {
        $message = "Announcement deleted successfully!";
        $message_type = "success";
    } else {
        $message = "Error deleting announcement: " . $conn->error;
        $message_type = "danger";
    }
}

// Add new directory entry
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_directory'])) {
    $dir_name = trim($_POST['dir_name']);
    $dir_department = trim($_POST['dir_department']);
    $dir_role = trim($_POST['dir_role']);
    $dir_email = trim($_POST['dir_email']);
    $dir_phone = trim($_POST['dir_phone']);
    $dir_room = trim($_POST['dir_room']);
    
    if (!empty($dir_name) && !empty($dir_department) && !empty($dir_role) && !empty($dir_email) && !empty($dir_phone) && !empty($dir_room)) {
        // Check if email already exists
        $check_stmt = $conn->prepare("SELECT id FROM directory WHERE email = ?");
        $check_stmt->bind_param("s", $dir_email);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $message = "Email already exists in directory!";
            $message_type = "danger";
        } else {
            $insert_stmt = $conn->prepare("INSERT INTO directory (name, department, role, email, phone, room_number) VALUES (?, ?, ?, ?, ?, ?)");
            $insert_stmt->bind_param("ssssss", $dir_name, $dir_department, $dir_role, $dir_email, $dir_phone, $dir_room);
            
            if ($insert_stmt->execute()) {
                $message = "Directory entry for '$dir_name' added successfully!";
                $message_type = "success";
            } else {
                $message = "Error adding directory entry: " . $conn->error;
                $message_type = "danger";
            }
        }
    } else {
        $message = "All directory fields are required!";
        $message_type = "danger";
    }
}

// Delete directory entry
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_directory'])) {
    $directory_id = $_POST['directory_id'];
    
    $stmt = $conn->prepare("DELETE FROM directory WHERE id = ?");
    $stmt->bind_param("i", $directory_id);
    
    if ($stmt->execute()) {
        $message = "Directory entry deleted successfully!";
        $message_type = "success";
    } else {
        $message = "Error deleting directory entry: " . $conn->error;
        $message_type = "danger";
    }
}

// Get all data for display
$all_users_result = $conn->query("SELECT id, username, email, department, role FROM interns ORDER BY id DESC");
$all_announcements_result = $conn->query("SELECT id, title, content, created_at FROM announcements ORDER BY created_at DESC");
$all_directory_result = $conn->query("SELECT id, name, department, role, email, phone, room_number, created_at FROM directory ORDER BY name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Control Panel - StandardStack</title>
    <link rel="stylesheet" href="main.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        .admin-header {
            background: linear-gradient(135deg, #dc3545, #fd7e14);
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .admin-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .section-header {
            color: #dc3545;
            border-bottom: 2px solid #dc3545;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        
        .form-control, .form-select {
            margin-bottom: 15px;
        }
        
        .btn-admin {
            background: linear-gradient(135deg, #dc3545, #fd7e14);
            border: none;
            padding: 12px 30px;
            font-weight: bold;
            color: white;
        }
        
        .btn-admin:hover {
            background: linear-gradient(135deg, #c82333, #e0660c);
            color: white;
        }
        
        .btn-danger-custom {
            background: #dc3545;
            border: none;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 0.8em;
        }
        
        .btn-danger-custom:hover {
            background: #c82333;
            color: white;
        }
        
        .back-btn {
            background: #6c757d;
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            margin-bottom: 20px;
            display: inline-block;
        }
        
        .back-btn:hover {
            background: #545b62;
            color: white;
            text-decoration: none;
        }
        
        .role-badge {
            font-size: 0.8em;
            padding: 4px 8px;
        }
        
        .announcement-item, .directory-item {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            border-left: 4px solid #dc3545;
        }
        
        .announcement-meta, .directory-meta {
            color: #6c757d;
            font-size: 0.9em;
            margin-bottom: 8px;
        }
        
        .nav-tabs .nav-link {
            color: #dc3545;
            font-weight: bold;
        }
        
        .nav-tabs .nav-link.active {
            background: #dc3545;
            color: white;
            border-color: #dc3545;
        }

        .directory-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 10px;
        }

        .directory-detail {
            background: #e9ecef;
            padding: 8px;
            border-radius: 4px;
            font-size: 0.9em;
        }

        .directory-detail strong {
            color: #495057;
        }
    </style>
</head>
<body class="body">
    <main style="padding: 20px;">
        <!-- Back to Dashboard -->
        <a href="dashboard.php" class="back-btn">
            <i class="bi bi-arrow-left"></i> Back to Dashboard
        </a>
        
        <!-- Admin Header -->
        <div class="admin-header">
            <h2><i class="bi bi-shield-check-fill"></i> Admin Control Panel</h2>
            <p>Manage users, announcements, directory, and system settings</p>
            <small>Logged in as: <?php echo htmlspecialchars($current_user); ?></small>
        </div>

        <!-- Success/Error Message -->
        <?php if (!empty($message)): ?>
        <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show">
            <?php echo htmlspecialchars($message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <!-- Navigation Tabs -->
        <ul class="nav nav-tabs" id="adminTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="users-tab" data-bs-toggle="tab" data-bs-target="#users" type="button">
                    <i class="bi bi-people-fill"></i> User Management
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="announcements-tab" data-bs-toggle="tab" data-bs-target="#announcements" type="button">
                    <i class="bi bi-megaphone-fill"></i> Announcements
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="directory-tab" data-bs-toggle="tab" data-bs-target="#directory" type="button">
                    <i class="bi bi-person-lines-fill"></i> Directory
                </button>
            </li>
        </ul>

        <div class="tab-content" id="adminTabsContent">
            <!-- User Management Tab -->
            <div class="tab-pane fade show active" id="users" role="tabpanel">
                <!-- Add New User Form -->
                <div class="admin-section">
                    <h4 class="section-header"><i class="bi bi-person-plus-fill"></i> Add New User</h4>
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Username:</label>
                                <input type="text" name="new_username" class="form-control" placeholder="Enter username" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email:</label>
                                <input type="email" name="new_email" class="form-control" placeholder="Enter email address" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Password:</label>
                                <input type="password" name="new_password" class="form-control" placeholder="Enter password" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Department:</label>
                                <select name="new_department" class="form-select" required>
                                    <option value="">Select Department</option>
                                    <option value="IT">IT</option>
                                    <option value="HR">HR</option>
                                    <option value="Finance">Finance</option>
                                    <option value="Marketing">Marketing</option>
                                    <option value="Operations">Operations</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Role:</label>
                                <select name="new_role" class="form-select" required>
                                    <option value="user">Regular User</option>
                                    <option value="admin">Administrator</option>
                                </select>
                            </div>
                        </div>
                        
                        <button type="submit" name="add_user" class="btn btn-admin">
                            <i class="bi bi-plus-circle"></i> Add User
                        </button>
                    </form>
                </div>

                <!-- Users List -->
                <div class="admin-section">
                    <h4 class="section-header"><i class="bi bi-people-fill"></i> All Users</h4>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Department</th>
                                    <th>Role</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($all_users_result->num_rows > 0): ?>
                                    <?php while ($user = $all_users_result->fetch_assoc()): ?>
                                    <tr>
                                        <td>#<?php echo $user['id']; ?></td>
                                        <td><strong><?php echo htmlspecialchars($user['username']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td><?php echo htmlspecialchars($user['department']); ?></td>
                                        <td>
                                            <span class="badge role-badge <?php echo $user['role'] == 'admin' ? 'bg-danger' : 'bg-primary'; ?>">
                                                <?php echo $user['role'] == 'admin' ? 'Admin' : 'User'; ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="text-center">No users found</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Announcements Management Tab -->
            <div class="tab-pane fade" id="announcements" role="tabpanel">
                <!-- Add New Announcement Form -->
                <div class="admin-section">
                    <h4 class="section-header"><i class="bi bi-plus-circle-fill"></i> Add New Announcement</h4>
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Announcement Title:</label>
                            <input type="text" name="announcement_title" class="form-control" placeholder="Enter announcement title" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Announcement Content:</label>
                            <textarea name="announcement_content" class="form-control" rows="4" placeholder="Enter announcement details" required></textarea>
                        </div>
                        
                        <button type="submit" name="add_announcement" class="btn btn-admin">
                            <i class="bi bi-megaphone-fill"></i> Post Announcement
                        </button>
                    </form>
                </div>

                <!-- Existing Announcements -->
                <div class="admin-section">
                    <h4 class="section-header"><i class="bi bi-list-ul"></i> Manage Announcements</h4>
                    <?php if ($all_announcements_result->num_rows > 0): ?>
                        <?php while ($announcement = $all_announcements_result->fetch_assoc()): ?>
                        <div class="announcement-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div style="flex: 1;">
                                    <h6 style="color: #dc3545; margin-bottom: 8px;">
                                        <i class="bi bi-bell-fill"></i> <?php echo htmlspecialchars($announcement['title']); ?>
                                    </h6>
                                    <p style="margin-bottom: 8px;"><?php echo htmlspecialchars($announcement['content']); ?></p>
                                    <div class="announcement-meta">
                                        <i class="bi bi-calendar3"></i> Posted: <?php echo date('M j, Y - g:i A', strtotime($announcement['created_at'])); ?>
                                    </div>
                                </div>
                                <div>
                                    <form method="POST" action="" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this announcement?')">
                                        <input type="hidden" name="announcement_id" value="<?php echo $announcement['id']; ?>">
                                        <button type="submit" name="delete_announcement" class="btn-danger-custom">
                                            <i class="bi bi-trash-fill"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="text-center" style="padding: 40px; color: #6c757d;">
                            <i class="bi bi-inbox" style="font-size: 3em;"></i><br>
                            No announcements found. Add your first announcement above!
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Directory Management Tab -->
            <div class="tab-pane fade" id="directory" role="tabpanel">
                <!-- Add New Directory Entry Form -->
                <div class="admin-section">
                    <h4 class="section-header"><i class="bi bi-person-plus-fill"></i> Add New Staff Member</h4>
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Full Name:</label>
                                <input type="text" name="dir_name" class="form-control" placeholder="Enter full name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Department:</label>
                                <input type="text" name="dir_department" class="form-control" placeholder="Enter department" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Role/Position:</label>
                                <input type="text" name="dir_role" class="form-control" placeholder="Enter role/position" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Address:</label>
                                <input type="email" name="dir_email" class="form-control" placeholder="Enter email address" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Phone Number:</label>
                                <input type="text" name="dir_phone" class="form-control" placeholder="Enter phone number" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Room Number:</label>
                                <input type="text" name="dir_room" class="form-control" placeholder="Enter room number" required>
                            </div>
                        </div>
                        
                        <button type="submit" name="add_directory" class="btn btn-admin">
                            <i class="bi bi-person-plus-fill"></i> Add Staff Member
                        </button>
                    </form>
                </div>

                <!-- Existing Directory Entries -->
                <div class="admin-section">
                    <h4 class="section-header"><i class="bi bi-person-lines-fill"></i> Manage Directory</h4>
                    <?php if ($all_directory_result->num_rows > 0): ?>
                        <?php while ($entry = $all_directory_result->fetch_assoc()): ?>
                        <div class="directory-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div style="flex: 1;">
                                    <h6 style="color: #dc3545; margin-bottom: 8px;">
                                        <i class="bi bi-person-fill"></i> <?php echo htmlspecialchars($entry['name']); ?>
                                    </h6>
                                    <div class="directory-info">
                                        <div class="directory-detail">
                                            <strong>Department:</strong> <?php echo htmlspecialchars($entry['department']); ?>
                                        </div>
                                        <div class="directory-detail">
                                            <strong>Role:</strong> <?php echo htmlspecialchars($entry['role']); ?>
                                        </div>
                                        <div class="directory-detail">
                                            <strong>Email:</strong> <?php echo htmlspecialchars($entry['email']); ?>
                                        </div>
                                        <div class="directory-detail">
                                            <strong>Phone:</strong> <?php echo htmlspecialchars($entry['phone']); ?>
                                        </div>
                                        <div class="directory-detail">
                                            <strong>Room:</strong> <?php echo htmlspecialchars($entry['room_number']); ?>
                                        </div>
                                        <div class="directory-detail">
                                            <strong>Added:</strong> <?php echo date('M j, Y', strtotime($entry['created_at'])); ?>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <form method="POST" action="" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this directory entry?')">
                                        <input type="hidden" name="directory_id" value="<?php echo $entry['id']; ?>">
                                        <button type="submit" name="delete_directory" class="btn-danger-custom">
                                            <i class="bi bi-trash-fill"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="text-center" style="padding: 40px; color: #6c757d;">
                            <i class="bi bi-person-x" style="font-size: 3em;"></i><br>
                            No directory entries found. Add your first staff member above!
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>