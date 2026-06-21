<?php
include('config.php');
include 'admin_sidebar.php';

// Handle search
if (isset($_POST['search'])) {
    $search = $conn->real_escape_string($_POST['search']);
    $query = "
        SELECT * FROM students 
        WHERE full_name LIKE '%$search%' 
        OR id LIKE '%$search%' 
        OR phone_number LIKE '%$search%' 
        OR nid_number LIKE '%$search%' 
        OR email LIKE '%$search%'
    ";
    $result = $conn->query($query);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin - Reset Student Password</title>
    <style>
        html { height: 100%; }
        body { 
            font-family: Arial, sans-serif; 
            background: #f5f5f5; 
            padding: 20px; 
            margin: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        h2 { color: #333; }
        form { margin-bottom: 20px; }
        input[type="text"] { width: 300px; padding: 8px; }
        button { padding: 8px 12px; background: #007BFF; color: white; border: none; cursor: pointer; }
        button:hover { background: #0056b3; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background: #007BFF; color: white; }
        a.reset-btn { background: #28a745; color: white; padding: 6px 10px; text-decoration: none; border-radius: 4px; }
        a.reset-btn:hover { background: #218838; }
        .main-content {
            flex: 1;
        }
        .footer {
            text-align: center; 
            padding: 10px; 
            background: #005baa; 
            color: white; 
            border-radius: 5px;
            margin-top: auto;
            width: 100%;
        }
    </style>
</head>
<body>

<img src="logo awash.png" alt="Awash Bank Logo" style="width: 50px; margin-top: 50px;">

<div class="main-content">
<h2>🔐 Reset Student Password</h2>
<form method="POST">
    <input type="text" name="search" placeholder="Search by Name, ID, Phone, NID, or Email" required>
    <button type="submit">Search</button>
</form>
<hr>

<?php if (isset($result)) { ?>
    <?php if ($result->num_rows > 0) { ?>
        <table>
            <tr>
                <th>ID</th>
                <th> ID</th>
                <th>Full Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>nid_number</th>
                <th>Reset Password</th>
            </tr>
            <?php while($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['full_name']; ?></td>
                    <td><?php echo $row['phone_number']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['nid_number']; ?></td>
                    <td><a class="reset-btn" href="reset_password_action.php?id=<?php echo $row['id']; ?>">Reset</a></td>
                </tr>
            <?php } ?>
        </table>
    <?php } else { ?>
        <p>No user found with that information.</p>
    <?php } ?>
<?php } ?>
</div>

<div class="footer">
    <img src="logo awash.png" alt="Awash Bank Logo" style="width: 20px; margin-top: 20px;">
    © <span id="year"></span> Awash Bank S.C. All rights reserved. | Addis Ababa, Ethiopia 
    <br>
    <span id="datetime"></span>
</div>

<script>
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