<?php include('config.php'); 
include 'admin_sidebar.php';
$search = ""; 
if (isset($_GET['search'])) { 
    $search = $conn->real_escape_string($_GET['search']); 
} 
// Fetch schools based on search or all if empty 
$sql = "SELECT * FROM schools WHERE school_name LIKE '%$search%' OR school_account LIKE '%$search%'"; 
$result = $conn->query($sql); 

if (isset($_POST['action']) && $_POST['action'] == 'add') {
    $school_name = $conn->real_escape_string($_POST['school_name']);
    $school_account = $conn->real_escape_string($_POST['school_account']);
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        $id = intval($_POST['id']);
        $fields = "(id, school_name, school_account)";
        $values = "($id, '$school_name', '$school_account')";
    } else {
        $fields = "(school_name, school_account)";
        $values = "('$school_name', '$school_account')";
    }
    $insert_sql = "INSERT INTO schools $fields VALUES $values";
    if ($conn->query($insert_sql) === TRUE) {
        header('Location: update_school.php');
        exit;
    } else {
        $error = "Error: " . $insert_sql . "<br>" . $conn->error;
    }
}
?> 
<!DOCTYPE html> 
<html> 
<head> 
    <title>Update School Info</title> 
    <style> 
        body { 
            font-family: Arial; 
            background: #f9f9f9; 
            padding: 20px; 
        } 
        input, button { 
            padding: 8px; 
            margin: 5px; 
        } 
        table { 
            border-collapse: collapse; 
            width: 100%; 
        } 
        th, td { 
            border: 1px solid #ddd; 
            padding: 8px; 
            text-align: center; 
        } 
        th { 
            background-color: #005baa; 
            color: white; 
        } 
        a { 
            text-decoration: none; 
            color: white; 
            padding: 5px 10px; 
            background: #28a745; 
            border-radius: 3px; 
        } 
        a:hover { 
            background: #218838; 
        } 
    </style> 
</head> 
<body> 
    <img src="logo awash.png" alt="Awash Bank Logo" style="width: 50px; margin-top: 50px;">
    <h2>Update School Information</h2> 
    <form method="get"> 
        <input type="text" name="search" placeholder="Search by school name or account" value="<?php echo htmlspecialchars($search); ?>"> 
        <button type="submit">Search</button> 
        <a href="update_school.php">Show All</a> 
        <a href="update_school.php?add=1">Add New School</a> 
    </form> 
    <hr> 
    <?php if (isset($_GET['add'])): ?>
         
        <form method="post" style="margin: 20px 0; padding: 15px; background: white; border: 1px solid #ddd; border-radius: 5px;"> 
            <h3>Add New School</h3> 
            <label>ID (optional, leave empty for auto):</label><br> 
            <input type="number" name="id" placeholder="Optional ID" min="1" style="padding: 8px; margin: 5px; width: 200px;"><br> 
            <label>School Name:</label><br> 
            <input type="text" name="school_name" placeholder="School Name" required style="padding: 8px; margin: 5px; width: 200px;"><br> 
            <label>School Account:</label><br> 
            <input type="text" name="school_account" placeholder="School Account" required style="padding: 8px; margin: 5px; width: 200px;"><br> 
            <input type="hidden" name="action" value="add"> 
            <button type="submit" style="padding: 8px; margin: 5px; background: #28a745; color: white; border: none; border-radius: 3px;">Add School</button> 
            <a href="update_school.php" style="padding: 8px; margin: 5px; background: #6c757d; color: white; text-decoration: none; border-radius: 3px;">Cancel</a> 
        </form> 
        <?php if (isset($error)): ?> 
            <p style="color: red;"><?php echo $error; ?></p> 
        <?php endif; ?> 
        <hr> 
    <?php endif; ?> 
    <table> 
        <tr> 
            <th>ID</th> 
            <th>School Name</th> 
            <th>Account Number</th> 
            <th>Action</th> 
        </tr> 
        <?php if($result && $result->num_rows > 0): ?> 
            <?php while($row = $result->fetch_assoc()): ?> 
                <tr> 
                    <td><?php echo $row['id']; ?></td> 
                    <td><?php echo htmlspecialchars($row['school_name']); ?></td> 
                    <td><?php echo htmlspecialchars($row['school_account']); ?></td> 
                    <td><a href="edit_school.php?id=<?php echo $row['id']; ?>">Edit</a></td> 
                </tr> 
            <?php endwhile; ?> 
        <?php else: ?> 
            <tr><td colspan="4">No schools found</td></tr> 
        <?php endif; ?> 
    </table> 
    
</body> 

</html>

<div class="footer" style="text-align:center; padding:10px; background:#005baa; color:white; margin-top:40px; border-radius:5px;">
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
