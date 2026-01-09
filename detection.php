<?php
session_start();
include 'db_connect.php';

// Redirect if not logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

// Fetch user name
$query = $conn->prepare("SELECT firstname, lastname FROM users WHERE email = ? LIMIT 1");
$query->bind_param("s", $email);
$query->execute();
$result = $query->get_result();
$user = $result->fetch_assoc();
$query->close();

$fullName = trim(($user['firstname'] ?? '') . " " . ($user['lastname'] ?? ''));
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Real-Time Detection | Drowning Detection</title>

<!-- Bootstrap + Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    display: flex;
}

/* Sidebar */
.sidebar {
    width: 260px;
    height: 100vh;
    position: fixed;
    background: linear-gradient(180deg, #0b63ff, #1a2e8a);
    padding: 25px;
    color: #fff;
}

.sidebar .logo-box {
    text-align: center;
    margin-bottom: 35px;
}

.sidebar a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 14px;
    font-size: 15px;
    text-decoration: none;
    color: #dce6ff;
    border-radius: 10px;
    margin-bottom: 12px;
    transition: 0.3s;
}

.sidebar a.active,
.sidebar a:hover {
    background: rgba(255,255,255,0.15);
    color: #fff;
}

.main-content {
    margin-left: 260px;
    padding: 10px 30px;
    width: calc(100% - 260px); /* full width minus sidebar */
}


/* Topbar */
.topbar {
    background: #fff;
    padding: 18px 28px;
    border-radius: 14px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.camera-card {
    width: 100%;
    background: #ffffff;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}

.camera-video img {
    width: 100%;
    height: 680px; /* wider and taller */
    border-radius: 14px;
    background: #000;
    object-fit: cover;
}

</style>

</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="logo-box">
        <img src="images/LOGO (2).png" alt="Logo" style="width:70px;">
        <!-- AI ALERT SOUND -->
<audio id="alertSound" src="siren.mp3"></audio>
<!-- AI Alert Banner -->
<div id="alertBox" 
     style="
        display:none;
        padding:15px;
        background:#ff3b3b;
        color:white;
        font-size:18px;
        margin-top:15px;
        border-radius:10px;
        text-align:center;">
    🚨 DROWNING DETECTED — RESPOND IMMEDIATELY!
</div>

        <h2 style="font-size:20px;">Drowning<br>Detection</h2>
    </div>

    <a href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a>
    <a href="detection.php" class="active"><i class="fas fa-video"></i> Real-Time Detection</a>
    <a href="logs.php"><i class="fas fa-list"></i> Detection Logs</a>
    <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="main-content">

    <div class="topbar">
        <h4>📡 CCTV Monitoring (Real-Time)</h4>
        <div class="user-info">
            <i class="fas fa-user-circle"></i> <?= $fullName ?>
        </div>
    </div>

    <!-- FULL WIDTH SINGLE CAMERA -->
    <div class="camera-card">

        <!-- Camera Feed -->
        <div class="camera-video">
            <h5>Camera 1 – Main Pool</h5>
            <img src="http://localhost:5001/video_feed?ts=<?= time(); ?>">
        </div>

    
    </div>

    <footer style="margin-top:40px; text-align:center; color:#666;">
        © 2025 Cavite State University - Bacoor Campus | Smart Drowning Detection System
    </footer>

</div>
<script>
let alertActive = false;

setInterval(() => {
    fetch("http://localhost:5001/latest_alert")
        .then(res => res.json())
        .then(data => {
            if (data && !alertActive) {
                alertActive = true;
                document.getElementById("alertBox").style.display = "block";

                const sound = document.getElementById("alertSound");
                if (sound && sound.paused) {
                    sound.play();
                }
            }
        })
        .catch(err => console.error(err));
}, 2000);
</script>

</body>
</html>
