<?php include 'header.php'; ?>
<div class="container mt-5 text-center">
   <img src="logo awash.png" alt="Awash Bank Logo" style="width: 200px; margin-top: 200px;">
   <h3>Welcome to Awash Bank School Fee Management System</h3>
   <p class="lead">This platform allows secure payment of school fees through Awash Bank.</p>
</div>

</body>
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

</html>
