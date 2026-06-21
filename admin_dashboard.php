<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Awash Bank School System</title>
    <style>
        html { height: 100%; }
        body { 
            font-family: Arial; 
            margin: 0; 
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .topbar {
            background: #005baa;
            color: white;
            padding: 15px;
            text-align: right;
        }
        
        .sidebar {
            width: 220px;
            background: #222;
            color: white;
            position: fixed;
            top: 0; bottom: 0;
            left: -220px;
            transition: left 0.3s;
            padding-top: 50px;
            z-index: 1000;
        }
        .closebtn {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 24px;
            cursor: pointer;
            color: white;
            z-index: 1;
        }
        .sidebar a {
            display: block;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            transition: 0.3s;
            border-bottom: 1px solid #333;
        }
        .sidebar a:nth-child(2n) {
            background: rgba(255, 255, 255, 0.05);
        }
        .sidebar a:hover { 
            background: #005baa; 
        }
        .menu-btn { 
            font-size: 25px; 
            cursor: pointer; 
            margin-left: 20px; 
            color: white; 
            float: left;
        }
        #main {
            flex: 1;
            margin-left: 20px; 
            margin-top: 60px;
            transition: margin-left 0.3s;
        }
        .footer {
            text-align: center; 
            padding: 10px; 
            background: #005baa; 
            color: white; 
            border-radius: 5px;
            clear: both;
            margin-top: auto;
        }
        .C{
            width: 60px;
            height: 60px;
            
        }
    </style>
</head>
<body>
    <div class="topbar">
        <img src="logo awash.png" alt="Awash Bank Logo" style="width: 50px;">
        <span class="menu-btn" onclick="toggleMenu()">☰</span>
        <span style="float: right; margin-right: 20px;">Welcome, <?php echo $_SESSION['admin']; ?> | <a href="logout.php" style="color:white;">Logout</a></span>
    </div>

    <div class="sidebar" id="sidebar">
        <span class="closebtn" onclick="closeNav()">×</span>
        <a href="admin_dashboard.php">🏠 Home</a>
        <a href="view_information.php">📖 View Information</a>
        <a href="approve_registration.php">✅ Approve Registration</a>
        <a href="approve_payments.php">💰 Approve Payments</a>
        <a href="generate_report.php">📊 Generate Report</a>
        <a href="update_school.php">🏫 Update School Info</a>
        <a href="reset_password.php">🔐 Reset Password</a>
    </div>

    <div id="main">
            <img src="logo awash.png" class="C" alt="Awash Bank Logo";>

        <h2>Welcome to Awash Bank School Management System</h2>
        <p>This dashboard allows you to manage school accounts, student registrations, payments, and reports.</p>
    </div>

    <div class="footer">
        <img src="logo awash.png" alt="Awash Bank Logo" style="width: 20px;">
        © <span id="year"></span> Awash Bank S.C. All rights reserved. | Addis Ababa, Ethiopia 
        <br>
        <span id="datetime"></span>
    </div>
    
    <script>
        function toggleMenu() {
            var sidebar = document.getElementById('sidebar');
            var main = document.getElementById('main');
            var computedLeft = window.getComputedStyle(sidebar).left;
            if (computedLeft === '0px') {
                sidebar.style.left = '-220px';
                main.style.marginLeft = '20px';
            } else {
                sidebar.style.left = '0px';
                main.style.marginLeft = '220px';
            }
        }

        function closeNav() {
            var sidebar = document.getElementById('sidebar');
            var main = document.getElementById('main');
            sidebar.style.left = '-220px';
            main.style.marginLeft = '20px';
        }

        // Display current year
        document.getElementById("year").textContent = new Date().getFullYear();

        // Display live date and time
        function updateDateTime() {
            const now = new Date();
            const options = { 
                weekday: 'long', year: 'numeric', month: 'long', 
                day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit'
            };
            document.getElementById("datetime").textContent = now.toLocaleString('en-US', options);
        }
        setInterval(updateDateTime, 1000);
        updateDateTime();
    </script>
</body>
</html>