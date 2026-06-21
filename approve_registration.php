<?php
// Start session and output buffering
session_start();
ob_start(); 

// Set admin name for topbar
$admin_name = $_SESSION['admin'] ?? 'Admin';

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "awash_school_fees"; 

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Approve or Reject actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action == 'approve') {
        $status = 'approved';
    } elseif ($action == 'reject') {
        $status = 'rejected';
    }

    $conn->query("UPDATE students SET status='$status' WHERE id=$id");

    // Redirect BEFORE any HTML output
    header("Location: approve_registration.php");
    exit();
}

// Fetch all students
$sql = "SELECT * FROM students";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Approve Student Registration - Admin Panel</title>
<style>
/* ------------------- Layout ------------------- */
body { font-family: Arial; background-color: #f3f6f9; margin: 0; padding: 0; transition: margin-left 0.3s; }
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
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}
.menu-btn { font-size: 25px; cursor: pointer; float: left; margin-right: 20px; color: white; }
.sidebar {
    width: 220px;
    background: #222;
    color: white;
    position: fixed;
    top: 60px;
    bottom: 0;
    left: -220px;
    transition: left 0.3s;
    padding-top: 20px;
    z-index: 999;
    overflow-y: auto;
}
.sidebar a { display: block; color: white; padding: 10px 20px; text-decoration: none; }
.sidebar a:hover { background: #005baa; }
.main-content { margin-left: 0; margin-top: 60px; padding: 20px; transition: margin-left 0.3s; }

/* ------------------- Table ------------------- */
h1 { text-align: center; color: #003366; margin-top:0; }
table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.1); margin-top: 20px; }
th, td { padding: 10px; border: 1px solid #ddd; text-align: center; font-size: 14px; }
th { background-color: #003366; color: white; }
img { width: 80px; height: 80px; border-radius: 8px; object-fit: cover; }
.btn { padding: 6px 12px; border: none; border-radius: 4px; color: white; cursor: pointer; text-decoration: none; font-weight: bold; margin:2px;}
.approve { background-color: #28a745; }
.reject { background-color: #dc3545; }
.approved { color: green; font-weight: bold; }
.rejected { color: red; font-weight: bold; }
.pending { color: orange; font-weight: bold; }
.A{
    width: 20px;
    height: 20px;
    border-radius: none;
}

/* Footer */
.footer { text-align:center; padding:4px; background:#005baa; color:white; margin-top:50px; border-radius:none; font-size:10px; }

</style>
</head>
<body>

<!-- Topbar -->
<div class="topbar">
    <span class="menu-btn" onclick="toggleMenu()">☰</span>
    <span>Welcome, <?php echo htmlspecialchars($admin_name); ?> | <a href="logout.php" style="color:white;">Logout</a></span>
</div>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <a href="admin_dashboard.php">🏠 Home</a>
    <a href="view_information.php">📖 View Information</a>
    <a href="approve_registration.php">✅ Approve Registration</a>
     <a href="approve_payments.php">💰 Approve Payments</a>
    <a href="generate_report.php">📊 Generate Report</a>
    <a href="update_school.php">🏫 Update School Info</a>
    
    <a href="reset_password.php">🔐 Reset Password</a>
</div>

<!-- Main Content -->
<div class="main-content" id="main-content">
<img src="logo awash.png" alt="Awash Bank Logo" style="width: 50px; margin-top: 50px;">
<h1>Approve or Reject Student Registration</h1>

<table>
<tr>
  <th>ID</th><th>Photo</th><th>Full Name</th><th>Mother's Name</th><th>Age</th>
  <th>Sex</th><th>School</th><th>NID</th><th>Email</th><th>Phone</th>
  <th>Account Number</th><th>Registered Date</th><th>Status</th><th>Action</th>
</tr>

<?php if ($result && $result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td>
                <?php if (!empty($row['photo'])): ?>
                    <img src="<?php echo htmlspecialchars($row['photo']); ?>" alt="Student Photo">
                <?php else: ?>
                    <span>No photo</span>
                <?php endif; ?>
            </td>
            <td><?php echo htmlspecialchars($row['full_name']); ?></td>
            <td><?php echo htmlspecialchars($row['mother_name']); ?></td>
            <td><?php echo htmlspecialchars($row['age']); ?></td>
            <td><?php echo htmlspecialchars($row['sex']); ?></td>
            <td><?php echo htmlspecialchars($row['school_name']); ?></td>
            <td><?php echo htmlspecialchars($row['nid_number']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['phone_number']); ?></td>
            <td><?php echo htmlspecialchars($row['account_number']); ?></td>
            <td><?php echo htmlspecialchars($row['created_at']); ?></td>
            <td>
                <?php
                if($row['status'] == 'approved') echo "<span class='approved'>Approved</span>";
                elseif($row['status'] == 'rejected') echo "<span class='rejected'>Rejected</span>";
                else echo "<span class='pending'>Pending</span>";
                ?>
            </td>
            <td>
                <a href="?action=approve&id=<?php echo $row['id']; ?>" class="btn approve">Approve</a>
                <a href="?action=reject&id=<?php echo $row['id']; ?>" class="btn reject">Reject</a>
            </td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr><td colspan="14">No registration data found</td></tr>
<?php endif; ?>
</table>
</div>

<!-- Footer -->
<div class="footer">
    <img src="logo awash.png" class="A" alt="Awash Bank Logo";>
    © <span id="year"></span> Awash Bank S.C. All rights reserved. | Addis Ababa, Ethiopia 
    <br>
    <span id="datetime"></span>
</div>

<script>
// Toggle sidebar
function toggleMenu() {
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('main-content');
    if (sidebar.style.left === '-220px' || sidebar.style.left === '') {
        sidebar.style.left = '0px';
        mainContent.style.marginLeft = '220px';
    } else {
        sidebar.style.left = '-220px';
        mainContent.style.marginLeft = '0px';
    }
}

// Footer year
document.getElementById("year").textContent = new Date().getFullYear();

// Live date & time
function updateDateTime() {
    const now = new Date();
    const options = { weekday:'long', year:'numeric', month:'long', day:'numeric', hour:'2-digit', minute:'2-digit', second:'2-digit' };
    document.getElementById("datetime").textContent = now.toLocaleString('en-US', options);
}
setInterval(updateDateTime, 1000);
updateDateTime();
</script>

<?php $conn->close(); ?>
</body>
</html>
