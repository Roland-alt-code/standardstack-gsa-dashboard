<?php
session_start();
include("db_connect.php");

// Redirect if not logged in
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

// Get all announcements from database, newest first
$announcements_result = $conn->query("SELECT id, title, content, created_at FROM announcements ORDER BY created_at DESC");
$announcements = [];

if ($announcements_result->num_rows > 0) {
    while ($row = $announcements_result->fetch_assoc()) {
        $announcements[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Announcements - StandardStack</title>
    <link rel="stylesheet" href="main.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
      /* Profile page specific styles */
      body .profile-background main .d-flex {
          display: flex !important;
          justify-content: center !important;
          align-items: center !important;
          min-height: 100vh;
      }

      .profile-card {
          width: 90% !important;
          max-width: 1200px;
          padding: 30px !important;
          margin: 20px auto !important;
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

      .search-container {
          margin: 20px 0;
          text-align: center;
      }

      .search-input {
          width: 60%;
          max-width: 400px;
          padding: 12px;
          border: 2px solid #8A2BE2;
          border-radius: 25px;
          font-size: 1em;
          outline: none;
      }

      .search-input:focus {
          border-color: #9932CC;
          box-shadow: 0 0 10px rgba(138, 43, 226, 0.3);
      }

      .announcement-item {
          background: #f8f9fa;
          border: 1px solid #dee2e6;
          border-radius: 10px;
          padding: 15px;
          margin: 10px 0;
          transition: all 0.3s ease;
          border-left: 4px solid #8A2BE2;
      }

      .announcement-item:hover {
          background: #e9ecef;
          transform: translateY(-2px);
          box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      }

      .announcement-title {
          font-weight: bold;
          color: #8A2BE2;
          font-size: 1.1em;
          margin-bottom: 8px;
      }

      .announcement-content {
          color: #333;
          margin-bottom: 8px;
          line-height: 1.5;
      }

      .announcement-date {
          color: #6c757d;
          font-size: 0.9em;
          font-style: italic;
      }

      .pagination-container {
          text-align: center;
          margin: 20px 0;
      }

      .pagination-btn {
          background: linear-gradient(135deg, #8A2BE2, #9932CC);
          color: white;
          border: none;
          padding: 10px 20px;
          margin: 0 5px;
          border-radius: 5px;
          cursor: pointer;
          font-weight: bold;
      }

      .pagination-btn:hover {
          background: linear-gradient(135deg, #9932CC, #8A2BE2);
      }

      .pagination-btn:disabled {
          background: #6c757d;
          cursor: not-allowed;
      }

      .back-btn {
          background: linear-gradient(135deg, #8A2BE2, #9932CC);
          color: white;
          padding: 12px 25px;
          border: none;
          border-radius: 8px;
          text-decoration: none;
          font-weight: bold;
          margin-top: 20px;
          display: inline-block;
          transition: all 0.3s ease;
      }

      .back-btn:hover {
          transform: translateY(-2px);
          box-shadow: 0 4px 15px rgba(138, 43, 226, 0.3);
          color: white;
          text-decoration: none;
      }

      .announcements-header {
          text-align: center;
          margin-bottom: 20px;
      }

      .announcements-count {
          color: #6c757d;
          font-size: 0.9em;
          margin-top: 10px;
      }

      .no-announcements {
          text-align: center;
          color: #6c757d;
          padding: 40px;
          font-style: italic;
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
        <div class="d-flex justify-content-center align-items-center" style="min-height: 100vh">
          <div class="card text-center profile-card">
            <!-- Header -->
            <div class="announcements-header">
              <img
                src="img/announcements2.OIP.jpg"
                class="profile-img mx-auto d-block"
                alt="Announcements"
              />
              <h3 class="card-title">
                <i class="bi bi-megaphone-fill"></i> Announcements
              </h3>
              <p class="announcements-count">
                <i class="bi bi-info-circle"></i> 
                <span id="totalCount"><?php echo count($announcements); ?></span> total announcements
              </p>
            </div>

            <!-- Search Bar -->
            <div class="search-container">
              <input
                type="text"
                id="searchInput"
                class="search-input"
                placeholder="🔍 Search announcements..."
              />
            </div>

            <!-- Announcements List -->
            <div id="announcementsList">
              <?php if (empty($announcements)): ?>
                <div class="no-announcements">
                  <i class="bi bi-inbox"></i><br>
                  No announcements available at the moment.
                </div>
              <?php endif; ?>
            </div>

            <!-- Pagination Controls -->
            <div id="paginationControls" class="pagination-container"></div>

            <!-- Back to Dashboard -->
            <div style="text-align: center;">
              <a href="dashboard.php" class="back-btn">
                <i class="bi bi-house-door-fill"></i> Back to Dashboard
              </a>
            </div>
          </div>
        </div>
      </main>
    </div>

    <script>
      // PHP data to JavaScript
      const announcements = <?php echo json_encode($announcements); ?>;
      
      const announcementsPerPage = 5;
      let currentPage = 1;
      let searchTerm = "";

      function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString() + ' at ' + date.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
      }

      function displayAnnouncements() {
        const container = document.getElementById("announcementsList");
        container.innerHTML = "";

        // Filter announcements by search term
        const filtered = announcements.filter(a =>
          a.title.toLowerCase().includes(searchTerm.toLowerCase()) ||
          a.content.toLowerCase().includes(searchTerm.toLowerCase())
        );

        // Update count display
        document.getElementById("totalCount").textContent = filtered.length;

        if (filtered.length === 0) {
          container.innerHTML = `
            <div class="no-announcements">
              <i class="bi bi-search"></i><br>
              No announcements match your search.
            </div>
          `;
          document.getElementById("paginationControls").innerHTML = "";
          return;
        }

        // Apply pagination
        const start = (currentPage - 1) * announcementsPerPage;
        const end = start + announcementsPerPage;
        const paginated = filtered.slice(start, end);

        // Render announcements
        paginated.forEach(announcement => {
          const div = document.createElement("div");
          div.className = "announcement-item";
          div.innerHTML = `
            <div class="announcement-title">
              <i class="bi bi-bell-fill"></i> ${announcement.title}
            </div>
            <div class="announcement-content">
              ${announcement.content}
            </div>
            <div class="announcement-date">
              <i class="bi bi-calendar3"></i> Posted: ${formatDate(announcement.created_at)}
            </div>
          `;
          container.appendChild(div);
        });

        renderPagination(filtered.length);
      }

      function renderPagination(totalItems) {
        const controls = document.getElementById("paginationControls");
        controls.innerHTML = "";

        const totalPages = Math.ceil(totalItems / announcementsPerPage);

        if (totalPages <= 1) return;

        if (currentPage > 1) {
          const prev = document.createElement("button");
          prev.className = "pagination-btn";
          prev.innerHTML = '<i class="bi bi-chevron-left"></i> Previous';
          prev.onclick = () => {
            currentPage--;
            displayAnnouncements();
          };
          controls.appendChild(prev);
        }

        // Page info
        const pageInfo = document.createElement("span");
        pageInfo.innerHTML = ` Page ${currentPage} of ${totalPages} `;
        pageInfo.style.margin = "0 15px";
        pageInfo.style.color = "#6c757d";
        controls.appendChild(pageInfo);

        if (currentPage < totalPages) {
          const next = document.createElement("button");
          next.className = "pagination-btn";
          next.innerHTML = 'Next <i class="bi bi-chevron-right"></i>';
          next.onclick = () => {
            currentPage++;
            displayAnnouncements();
          };
          controls.appendChild(next);
        }
      }

      // Search functionality
      document.getElementById("searchInput").addEventListener("keyup", e => {
        searchTerm = e.target.value;
        currentPage = 1;
        displayAnnouncements();
      });

      // Initialize display
      displayAnnouncements();
    </script>
  </body>
</html>