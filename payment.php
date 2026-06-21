<?php
include 'db.php';
include 'header.php'; // header.php includes session_start() and db.php

// Ensure student is logged in
$student_id = $_SESSION['student_id'] ?? null;
if(!$student_id){
    header("Location: login.php");
    exit;
}

// Fetch student info
$stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

// Fetch school account
$school_account = '';
if ($student && !empty($student['school_name'])) {
    $stmt_school = $conn->prepare("SELECT school_account FROM schools WHERE school_name = ?");
    $stmt_school->bind_param("s", $student['school_name']);
    $stmt_school->execute();
    $school_result = $stmt_school->get_result();
    $school = $school_result->fetch_assoc();
    $school_account = $school['school_account'] ?? 'Not found';
}
?>

<div class="container mt-5">
   <img src="logo awash.png" alt="Awash Bank Logo" style="width: 50px; margin-top: 50px;">
   <h3>💳 Make a Payment</h3>
   <form action="process_payment.php" method="post">
      <input type="hidden" name="student_id" value="<?=$student['id']?>">

      <!-- Student Info -->
      <div class="mb-3">
         <label class="form-label">Full Name</label>
         <input type="text" class="form-control" value="<?=$student['full_name']?>" readonly>
      </div>

      <div class="mb-3">
         <label class="form-label">School</label>
         <input type="text" class="form-control" value="<?=$student['school_name']?>" readonly>
      </div>

      <div class="mb-3">
         <label class="form-label">School Account Number</label>
         <input type="text" class="form-control" value="<?=$school_account?>" readonly>
      </div>

      <div class="mb-3">
         <label class="form-label">Account Number</label>
         <input type="text" class="form-control" value="<?=$student['account_number']?>" readonly>
      </div>

      <div class="mb-3">
         <label class="form-label">Phone Number</label>
         <input type="text" class="form-control" value="<?=$student['phone_number']?>" readonly>
      </div>

      <!-- Payment Inputs -->
      <div class="mb-3">
         <label class="form-label">Select Fee Type</label>
         <select name="fee_type" class="form-control" required>
            <option value="">-- Select Fee --</option>
            <option value="Registration">Registration Fee</option>
            <option value="Penalty">Penalty Fee</option>
            <option value="Monthly">Monthly Fee</option>
            <option value="Yearly">Yearly Fee</option>
            <option value="Other">Other</option>
         </select>
      </div>

      <div class="mb-3">
         <label class="form-label">Amount (Birr)</label>
         <input type="number" name="amount" class="form-control" required min="1">
      </div>

      <button type="submit" class="btn btn-success">Submit Payment</button>
   </form>
</div>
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


