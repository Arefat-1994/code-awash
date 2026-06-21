<?php
include 'db.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['register'])) {
        $full_name   = trim($_POST['full_name']);
        $age         = intval($_POST['age']);
        $mother_name = trim($_POST['mother_name']);
        $sex         = trim($_POST['sex']);
        $school_name = trim($_POST['school_name']);
        $nid_number  = trim($_POST['nid']);
        $email       = trim($_POST['email']);
        $password    = $_POST['password'];
        $confirm     = $_POST['confirm_password'];
        $phone_number= trim($_POST['phone']);
        $awashChoice = $_POST['awash_choice'];

        $account_number = ($awashChoice === "Yes" && !empty($_POST['account_number'])) 
            ? $_POST['account_number'] 
            : "013" . substr(str_shuffle("0123456789"), 0, 10);

        if ($password !== $confirm) {
            $message = "❌ Passwords do not match. Please try again.";
        } else {
            $password_hash = password_hash($password, PASSWORD_BCRYPT);

            $photo = "";
            if (!empty($_FILES['photo']['name'])) {
                $uploadDir = "assets/uploads/";
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
                $photo = $uploadDir . time() . "_" . basename($_FILES['photo']['name']);
                move_uploaded_file($_FILES['photo']['tmp_name'], $photo);
            }

            $check = $conn->prepare("SELECT * FROM students WHERE email=? OR phone_number=?");
            $check->bind_param("ss", $email, $phone_number);
            $check->execute();
            $res = $check->get_result();
            if ($res->num_rows > 0) {
                $message = "⚠️ A student with this email or phone already exists!";
            } else {
                $stmt = $conn->prepare("INSERT INTO students 
                    (full_name, age, mother_name, sex, school_name, nid_number, email, password_hash, phone_number, account_number, photo, created_at, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), 'pending')");
                
                $stmt->bind_param("sisssssssss", 
                    $full_name, 
                    $age, 
                    $mother_name, 
                    $sex, 
                    $school_name, 
                    $nid_number, 
                    $email, 
                    $password_hash, 
                    $phone_number, 
                    $account_number, 
                    $photo
                );

                if ($stmt->execute()) {
                    echo "<script>
                        alert('✅ Registration successful! Your Awash Account: $account_number');
                        window.location.href='login.php';
                    </script>";
                    exit;
                } else {
                    $message = "❌ Database Error: " . $stmt->error;
                }
            }
        }
    }
}
?>

<!-- CSS (keep your styling, cleaned redundancy) -->
<style>
body {
    background: linear-gradient(to bottom, #e6f2ff, #ffffff);
    font-family: 'Segoe UI', sans-serif;
}
.container {
    max-width: 600px;
    margin: 60px auto;
    background: #f0f8ff;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    padding: 30px 40px;
}
h3 { text-align:center; color:#005baa; margin-bottom:25px; }
.form-label { font-weight:bold; color:#333; }
.form-control, select {
    width:100%; padding:10px; margin-top:6px; margin-bottom:15px;
    border:1px solid #ccc; border-radius:8px; box-sizing:border-box;
}
.btn-success {
    background-color:#005baa; border:none; color:white; padding:10px;
    width:100%; border-radius:8px; cursor:pointer; font-size:16px;
}
.btn-success:hover { background-color:#004080; }
.btn-link { display:block; text-align:center; margin-top:10px; color:#005baa; text-decoration:none; }
.btn-link:hover { text-decoration:underline; }
.alert { background-color:#ffdddd; color:#b30000; padding:10px; border-radius:5px; margin-bottom:15px; }
.footer { text-align:center; padding:12px; background:#005baa; color:white; margin-top:40px; border-radius:8px; font-size:14px; }
.footer img { width:24px; vertical-align:middle; }
</style>

<!-- HTML -->
<div class="container mt-5">
   <img src="logo awash.png" alt="Awash Bank Logo" style="width: 50px; display:block; margin:0 auto 15px;">
   <h3>Student Registration</h3>
   <?php if($message) echo "<div class='alert'>$message</div>"; ?>
   <form id="regForm" method="POST" enctype="multipart/form-data">
      <div class="mb-3"><label class="form-label">Full Name</label><input name="full_name" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Age</label><input name="age" type="number" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Mother Name</label><input name="mother_name" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Gender</label>
        <select name="sex" class="form-control" required>
          <option value="">Select Gender</option><option>Male</option><option>Female</option>
        </select>
      </div>
      <div class="mb-3"><label class="form-label">Select School</label>
        <select name="school_name" class="form-control" required>
          <option value="">Select School</option><option>Geeze</option><option>Mewada</option><option>South</option><option>Sitra</option><option>Nolawi</option>
        </select>
      </div>
      <div class="mb-3"><label class="form-label">National ID</label><input name="nid" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Email</label><input name="email" type="email" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Phone</label><input name="phone" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Password</label><input name="password" type="password" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Confirm Password</label><input name="confirm_password" type="password" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Do you have an Awash Account?</label>
         <select name="awash_choice" id="awash_choice" class="form-control" onchange="toggleAccount()" required>
            <option value="">Select</option><option>No</option><option>Yes</option>
         </select>
      </div>
      <div class="mb-3" id="account_div" style="display:none;">
         <label class="form-label">Account Number</label>
         <input name="account_number" id="account_number" class="form-control" placeholder="Enter Your Account Number">
      </div>
      <div class="mb-3"><label class="form-label">Photo</label><input type="file" name="photo" class="form-control" accept="image/*"></div>
      <button type="button" class="btn btn-primary" onclick="previewForm()">Preview</button>
      <button type="submit" name="register" class="btn btn-success" id="registerBtn" style="display:none;">Register</button>
   </form>
   <a href="login.php" class="btn btn-link">Login here if you have an account</a>
</div>

<div id="preview" class="container mt-5" style="display:none;">
   <h3>Review Your Information</h3>
   <div id="previewContent"></div>
   <button type="button" class="btn btn-secondary" onclick="editForm()">Edit</button>
   <button type="button" class="btn btn-success" onclick="registerForm()">Register</button>
</div>

<div class="footer">
    <img src="logo awash.png" alt="Awash Bank Logo"><br>
    © <span id="year"></span> Awash Bank S.C. All rights reserved. | Addis Ababa, Ethiopia 
    <br><span id="datetime"></span>
</div>

<script>
function toggleAccount() {
  document.getElementById('account_div').style.display = (document.getElementById('awash_choice').value === 'Yes') ? 'block' : 'none';
}

function previewForm() {
  const form = document.getElementById('regForm');
  const data = new FormData(form);
  let html = '';
  data.forEach((v,k)=>{
    if(k!=='photo' && k!=='password' && k!=='confirm_password' && k!=='account_number'){
      html += `<div class="mb-3"><strong>${k.replace('_',' ')}:</strong> <div class="form-control-plaintext">${v}</div></div>`;
    }
  });
  const awashChoice = data.get('awash_choice');
  const accountPreview = (awashChoice==='Yes' && data.get('account_number')) ? data.get('account_number') : (awashChoice==='No' ? '013'+Math.floor(1000000000 + Math.random()*9000000000) : 'Select an option');
  html += `<div class="mb-3"><strong>Awash Account:</strong> <div class="form-control-plaintext">${accountPreview}</div></div>`;
  const file = data.get('photo');
  if(file && file.name){
    const imgUrl = URL.createObjectURL(file);
    html += `<div class="mb-3"><strong>Photo:</strong> <img src='${imgUrl}' style='max-width:150px;border:1px solid #ddd;border-radius:5px;'></div>`;
  }
  document.getElementById('previewContent').innerHTML = html;
  form.style.display='none';
  document.getElementById('preview').style.display='block';
}
function editForm(){
  document.getElementById('regForm').style.display='block';
  document.getElementById('preview').style.display='none';
}
function registerForm(){ document.getElementById('registerBtn').click(); }
document.getElementById("year").textContent = new Date().getFullYear();
function updateDateTime(){
    const now = new Date();
    const options = { weekday:'long', year:'numeric', month:'long', day:'numeric', hour:'2-digit', minute:'2-digit', second:'2-digit' };
    document.getElementById("datetime").textContent = now.toLocaleString('en-US', options);
}
setInterval(updateDateTime, 1000);
updateDateTime();
</script>
