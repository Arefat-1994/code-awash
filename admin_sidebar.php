<?php
// admin_sidebar.php
// Include this file on admin pages with: include 'admin_sidebar.php';
session_start();
$admin_name = $_SESSION['admin'] ?? 'Admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel - Awash Bank School Fees</title>
<style>
/* ======== GLOBAL ======== */
body {
  font-family: "Segoe UI", Arial, sans-serif;
  background-color: #f3f6f9;
  margin: 0;
  padding: 0;
  transition: margin-left 0.3s ease;
}

/* ======== TOPBAR ======== */
.topbar {
  background: #005baa;
  color: white;
  padding: 15px;
  text-align: right;
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  z-index: 1000;
  display: flex;
  align-items: center;
  justify-content: space-between;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.menu-btn {
  font-size: 24px;
  cursor: pointer;
  background: none;
  border: none;
  color: white;
  padding: 5px 10px;
}

.top-welcome {
  font-size: 15px;
}

.top-welcome a {
  color: #ffd700;
  text-decoration: none;
  margin-left: 10px;
}

/* ======== SIDEBAR ======== */
.sidebar {
  position: fixed;
  top: 0;
  left: -250px;
  width: 250px;
  height: 100%;
  background-color: #005baa;
  color: white;
  transition: 0.4s ease;
  padding-top: 60px;
  z-index: 999;
  overflow-y: auto;
}

.sidebar.active {
  left: 0;
}

.sidebar a {
  display: block;
  padding: 14px 20px;
  color: white;
  text-decoration: none;
  transition: background 0.3s;
  font-size: 15px;
}

.sidebar a:hover {
  background-color: #003e7e;
}

.sidebar .close-btn {
  position: absolute;
  top: 15px;
  right: 20px;
  font-size: 24px;
  color: white;
  background: none;
  border: none;
  cursor: pointer;
}

/* ======== MAIN CONTENT ======== */
.main-content {
  margin-top: 60px;
  padding: 20px;
  transition: margin-left 0.3s ease;
}

/* When sidebar active */
.content-shift {
  margin-left: 250px;
}

/* ======== TABLE STYLE ======== */
table {
  border-collapse: collapse;
  width: 100%;
  background: white;
  box-shadow: 0 0 10px rgba(0,0,0,0.1);
  margin-top: 20px;
}
th, td {
  padding: 10px;
  border: 1px solid #ddd;
  text-align: center;
  font-size: 14px;
}
th {
  background-color: #003366;
  color: white;
}
.approved { color: green; font-weight: bold; }
.rejected { color: red; font-weight: bold; }
.pending { color: orange; font-weight: bold; }
.btn {
  padding: 6px 12px;
  border: none;
  border-radius: 4px;
  color: white;
  cursor: pointer;
  font-weight: bold;
  margin: 2px;
}
.approve { background-color: #28a745; }
.reject { background-color: #dc3545; }

/* ======== RESPONSIVE DESIGN ======== */
@media (max-width: 768px) {
  .sidebar {
    width: 100%;
    left: -100%;
    background-color: rgba(0, 91, 170, 0.98);
  }

  .sidebar.active {
    left: 0;
  }

  .main-content {
    margin-left: 0 !important;
  }

  .menu-btn {
    font-size: 22px;
    padding: 8px;
  }

  .topbar {
    flex-direction: row;
    justify-content: space-between;
    padding: 10px 15px;
  }
}
</style>
</head>
<body>

<!-- ======== TOP BAR ======== -->
<div class="topbar">
  <button class="menu-btn" onclick="toggleSidebar()">☰</button>
  <div class="top-welcome">
    Welcome, <?php echo htmlspecialchars($admin_name); ?> |
    <a href="logout.php">Logout</a>
  </div>
</div>

<!-- ======== SIDEBAR ======== -->
<div class="sidebar" id="sidebar">
  <button class="close-btn" onclick="toggleSidebar()">×</button>
  <a href="admin_dashboard.php">🏠 Home</a>
  <a href="view_information.php">📖 View Information</a>
  <a href="approve_registration.php">✅ Approve Registration</a>
  <a href="approve_payments.php">💰 Approve Payments</a>
  <a href="generate_report.php">📊 Generate Report</a>
  <a href="update_school.php">🏫 Update School Info</a>
  <a href="reset_password.php">🔐 Reset Password</a>
</div>

<!-- ======== MAIN CONTENT ======== -->
<div class="main-content" id="main-content">
  <!-- Page-specific content will appear here -->
</div>

<!-- ======== SCRIPT ======== -->
<script>
function toggleSidebar() {
  const sidebar = document.getElementById("sidebar");
  const content = document.getElementById("main-content");
  sidebar.classList.toggle("active");
  content.classList.toggle("content-shift");
}
</script>

</body>
</html>
