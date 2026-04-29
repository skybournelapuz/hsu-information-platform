<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db = "umak_hsu"; 

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        header("Location: homepage.html");
        exit();
    } else {
        $error = "Invalid username or password."; // store error
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>UMak HSU IP</title>

<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">

<style>
:root{
    --umak-blue:#002347;
    --umak-accent:#FFD700;
    --glass:rgba(255,255,255,.95);
}

body{
    margin:0;
    font-family:'Open Sans',sans-serif;
    background:url('umakadmn.jpg') no-repeat center center fixed;
    background-size:cover;
}

header{
    background:var(--umak-blue);
    color:white;
    padding:25px;
    text-align:center;
    border-bottom:4px solid var(--umak-accent);
}

nav{
    background:rgba(0,85,165,.8);
    backdrop-filter:blur(10px);
    padding:15px;
    text-align:center;
    position:sticky;
    top:0;
}
nav a{color:white;text-decoration:none;margin:0 15px;font-weight:600;}

footer { 
    position: fixed; 
    bottom: 0; 
    width: 100%; 
    padding: 15px; 
    background: #003366; 
    color: white; 
    text-align: center; 
    }

    nav a.disabled { pointer-events: none; color: gray; cursor: default; }
    
</style>
</head>

<body>

<header>
<h1>UMak HSU Information Platform</h1>
<p>University of Makati</p>
</header>
<footer>© 2026 UMak HSU Information Platform</footer>

<div style="display:flex;justify-content:center;align-items:center;height:60vh;flex-direction:column;">

    <?php if(!empty($error)): ?>
    <div style="
        background:#ffdddd;
        color:#a70000;
        padding:6px;
        margin-bottom:10px;
        border:1px solid #a70000;
        border-radius:5px;
        width:260px;   /* smaller width */
        text-align:center;
        font-size:14px; /* slightly smaller text */
    ">
        <?php echo $error; ?>
    </div>
<?php endif; ?>

    <form action="" method="POST" 
      style="background:white;padding:30px;border-radius:10px;width:300px;margin-bottom:15px;">
        
        <h2 style="text-align:center;">Login</h2>

        <label>Username</label><br>
        <input type="text" name="username" required style="width:93.5%;padding:8px;"><br><br>

        <label>Password</label><br>
        <input type="password" name="password" required style="width:93.5%;padding:8px;"><br><br>

        <button type="submit" 
        style="
            width:100%;
            padding:10px;
            background:var(--umak-blue);
            color:white;
            border:none;
            border-radius:5px;
            cursor:pointer;
            transition:0.3s;
        "
        onmouseover="this.style.background='var(--umak-accent)'; this.style.color='black';"
        onmouseout="this.style.background='var(--umak-blue)'; this.style.color='white';">
    Login
</button>

        <hr style="margin:15px 0;">

        <button type="button" onclick="continueAsGuest()" 
        style="
            width:100%;
            padding:10px;
            background:#ccc;
            color:var(--umak-blue);
            border:none;
            border-radius:5px;
            cursor:pointer;
            transition:0.3s;
        "
        onmouseover="this.style.background='var(--umak-blue)'; this.style.color='white';"
        onmouseout="this.style.background='#ccc'; this.style.color='var(--umak-blue)';">
    Continue as Guest
</button>

    </form>

    <div style="background:rgba(255,255,255,0.9);padding:15px;border-radius:8px;text-align:center;width:320px;border:1px solid #002347;">
        Use the Username and Password sent to your email to proceed to log-in and enroll.
    </div>
</div>

<script>
function openModal(id){
    document.getElementById(id).classList.add("active");
}
function closeAll(){
    document.querySelectorAll(".modal").forEach(m=>m.classList.remove("active"));
}
</script>
<script>
function continueAsGuest() {
    window.location.href = "homepageguest.html";
}
</script>
</body>

<form action="login.php" method="POST"></form>
</html>