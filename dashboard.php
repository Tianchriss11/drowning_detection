<?php
session_start();
include 'db_connect.php';

// Require user to be logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

// Fetch user name (auto-updates if changed in settings)
$query = $conn->prepare("SELECT firstname, lastname FROM users WHERE email = ? LIMIT 1");
$query->bind_param("s", $email);
$query->execute();
$res = $query->get_result();
$user = $res->fetch_assoc();
$query->close();

$firstName = $user['firstname'] ?? '';
$lastName = $user['lastname'] ?? '';
$fullName = trim("$firstName $lastName");

// Fetch dashboard stats
$activeCameras     = fetch_count($conn, "SELECT COUNT(*) AS cnt FROM cameras WHERE is_active = 1");
$ongoingAlerts     = fetch_count($conn, "SELECT COUNT(*) AS cnt FROM alerts WHERE status = 'ongoing'");
$detectionsToday   = fetch_count($conn, "SELECT COUNT(*) AS cnt FROM alerts WHERE DATE(alert_time) = CURDATE()");
$totalIncidents    = fetch_count($conn, "SELECT COUNT(*) AS cnt FROM alerts");

// Helper function for cleaner code
function fetch_count($conn, $query) {
    $res = $conn->query($query);
    $row = $res ? $res->fetch_assoc() : [];
    return (int)($row['cnt'] ?? 0);
}

// Graph data (last 7 days)
$labels = [];
$data7  = [];
for ($i = 6; $i >= 0; $i--) {
    $day = date("Y-m-d", strtotime("-$i days"));
    $labels[] = date("M d", strtotime($day));

    $res = $conn->query("SELECT COUNT(*) AS cnt FROM alerts WHERE DATE(alert_time) = '$day'");
    $row = $res->fetch_assoc();
    $data7[] = (int)($row['cnt'] ?? 0);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard | Drowning Detection System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    :root {
        --primary: #0b63ff;
        --accent: #1a2e8a;
        --card: #ffffff;
    }

    body {
        margin: 0;
        display: flex;
        font-family: 'Poppins', sans-serif;
        background: #eef3ff;
    }

    /* Sidebar */
    .sidebar {
        width: 260px;
        height: 100vh;
        background: linear-gradient(180deg, var(--primary), var(--accent));
        padding: 25px;
        position: fixed;
        color: #fff;
    }
    .sidebar a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        margin-bottom: 12px;
        color: #dce6ff;
        text-decoration: none;
        border-radius: 8px;
        transition: 0.25s;
    }
    .sidebar a.active, .sidebar a:hover {
        background: rgba(255,255,255,0.15);
        color: #fff;
        transform: translateX(6px);
    }

    /* Main Area */
    .main-content {
        margin-left: 260px;
        padding: 25px;
        width: 100%;
    }

    /* Header */
    .topbar {
        background: #fff;
        padding: 18px 24px;
        border-radius: 14px;
        box-shadow: 0 4px 14px rgba(0,0,0,0.08);
        display: flex;
        justify-content: space-between;
        margin-bottom: 25px;
    }

    .user-info {
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Stat Cards */
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
    }

    .card-box {
        background: var(--card);
        padding: 22px;
        border-radius: 14px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.05);
    }

    .card-box h6 {
        font-weight: 700;
        color: #1d2d50;
    }

    .value {
        font-size: 32px;
        margin-top: 5px;
        font-weight: 900;
        color: var(--primary);
    }

    /* Graph Card */
    .graph-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 35px;
    }

    .graph-card {
        width: 85%;
        background: #fff;
        padding: 25px;
        border-radius: 18px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.06);
    }

    .feature-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 20px;
        margin-top: 25px;
    }

    footer {
        text-align: center;
        margin-top: 40px;
        color: #666;
    }
</style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="mb-4 text-center">
        <img src="images/LOGO (2).png" width="60">
        <h2 style="font-size:20px; margin-top:10px;">Drowning<br>Detection</h2>
    </div>

    <a href="dashboard.php" class="active"><i class="fas fa-chart-line"></i> Dashboard</a>
    <a href="detection.php"><i class="fas fa-video"></i> Real-Time Detection</a>
    <a href="logs.php"><i class="fas fa-list"></i>Detection Logs</a>
    <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<div class="main-content">

    <!-- HEADER -->
    <div class="topbar">
        <div>
            <h4 class="m-0">📊 Drowning Detection Dashboard</h4>
            <small>System Overview & Status</small>
        </div>
        <div class="user-info">
            <i class="fas fa-user-circle"></i>
            <?= htmlspecialchars($fullName) ?>
        </div>
    </div>

    <!-- STATS -->
    <div class="stat-grid">
        <div class="card-box">
            <h6>Active Cameras</h6>
            <div class="value"><?= $activeCameras ?></div>
        </div>
        <div class="card-box">
            <h6>Ongoing Alerts</h6>
            <div class="value"><?= $ongoingAlerts ?></div>
        </div>
        <div class="card-box">
            <h6>Detections Today</h6>
            <div class="value"><?= $detectionsToday ?></div>
        </div>
        <div class="card-box">
            <h6>Total Incidents</h6>
            <div class="value"><?= $totalIncidents ?></div>
        </div>
    </div>

    <!-- GRAPH -->
    <div class="graph-wrapper">
        <div class="graph-card">
            <h6>📈 Detection Trend (Last 7 Days)</h6>
            <canvas id="weekChart" height="180"></canvas>
        </div>
    </div>

    <!-- NEW FEATURE CARDS -->
    <div class="feature-grid">
        <div class="card-box">
            <h6>🚨 Last Alert</h6>
            <p class="small">
                Shows the most recent drowning detection alert logged to the system.
            </p>
            <a href="logs.php" class="btn btn-primary btn-sm">View Logs</a>
        </div>

        <div class="card-box">
            <h6>🎥 Camera Health</h6>
            <p class="small">
                Ensures all connected CCTV cameras are online and streaming correctly.
            </p>
            <a href="settings.php" class="btn btn-outline-primary btn-sm">Manage Cameras</a>
        </div>
    </div>

    <footer>© 2025 Cavite State University - Bacoor Campus | Smart Drowning Detection System</footer>

</div>

<script>
let labels = <?= json_encode($labels) ?>;
let data7 = <?= json_encode($data7) ?>;

new Chart(document.getElementById("weekChart"), {
    type: "line",
    data: {
        labels: labels,
        datasets: [{
            label: "Alerts",
            data: data7,
            borderWidth: 3,
            borderColor: "#0b63ff",
            tension: 0.35,
            fill: true,
            backgroundColor: "rgba(11,99,255,0.12)"
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } }
    }
});
</script>

</body>
</html>
