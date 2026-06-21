<?php
include('config.php');
include 'admin_sidebar.php';

if (!isset($_GET['id'])) {
    header("Location: reset_password.php");
    exit();
}

$id = intval($_GET['id']);

// Fetch the selected student's info
$query = "SELECT * FROM students WHERE id = $id";
$result = $conn->query($query);
if ($result->num_rows == 0) {
    echo "Student not found.";
    exit();
}
$student = $result->fetch_assoc();

// Handle password update
if (isset($_POST['new_password'])) {
    $new_password = $_POST['new_password'];
    if (strlen($new_password) < 6) {
        echo "<script>alert('Password must be at least 6 characters long!');</script>";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update = "UPDATE students SET password_hash = '$hashed_password' WHERE id = $id";
        if ($conn->query($update)) {
            echo "<script>
                    alert('Password successfully reset for {$student['full_name']}!');
                    window.location.href='reset_password.php';
                  </script>";
        } else {
            echo "<script>alert('Error updating password.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password - <img src="logo awash.png" alt="Awash Bank Logo" style="width: 50px; margin-top: 50px;"><?php echo htmlspecialchars($student['full_name']); ?></title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; width: 400px; margin: 0 auto; box-shadow: 0 0 8px rgba(0,0,0,0.1); }
        h3 { color: #333; }
        input[type="password"], button { width: 100%; padding: 10px; margin-top: 10px; }
        button { background: #007BFF; color: white; border: none; cursor: pointer; }
        button:hover { background: #0056b3; }
        .info { margin-bottom: 15px; color: #555; }
    </style>
</head>
<body>

<div class="card">
    <h3>Reset Password for <?php echo htmlspecialchars($student['full_name']); ?></h3>
    <div class="info">
        <strong> ID:</strong> <?php echo $student['id']; ?><br>
        <strong>Phone:</strong> <?php echo $student['phone_number']; ?><br>
        <strong>Email:</strong> <?php echo $student['email']; ?><br>
        <strong>NID:</strong> <?php echo $student['nid_number']; ?>
    </div>

    <form method="POST">
        <label>Enter New Password:</label><br>
        <input type="password" name="new_password" placeholder="Enter new password" required>
        <button type="submit">Update Password</button>
    </form>
</div>

</body>

</html>
<div class="footer" style="text-align:center; padding:10px; background:#005baa; color:white; margin-top:40px; border-radius:5px;">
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
