<?php
session_start();
include 'db_connect.php';

/* ======================
   AUTH
====================== */
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

/* ======================
   USER INFO
====================== */
$stmt = $conn->prepare("SELECT firstname, lastname FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

$fullName = trim(($user['firstname'] ?? '') . ' ' . ($user['lastname'] ?? ''));

/* ======================
   SYSTEM SETTINGS
====================== */
$settings = $conn->query("SELECT * FROM system_settings WHERE id = 1 LIMIT 1")->fetch_assoc();

if (!$settings) {
    $settings = [
        'alert_sensitivity' => 'Medium',
        'notify_email' => 1,
        'notify_sound' => 1,
        'notify_screen' => 1,
        'start_time' => '06:00:00',
        'end_time' => '22:00:00',
        'access_level_default' => 'Admin',
        'system_mode' => 'Active',
        'pool_depth' => '1.8',
        'camera_height' => '3.0'
    ];
}

/* ======================
   CAMERAS
====================== */
$cameras = $conn->query("
    SELECT id, camera_name, rtsp_url, is_active
    FROM cameras
    ORDER BY created_at DESC
")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Settings | Drowning Detection</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<style>
:root {
    --primary:#0b63ff;
    --accent:#1a2e8a;
}
body {
    margin:0;
    font-family:'Poppins',sans-serif;
    background:#eef3ff;
    display:flex;
}
.sidebar {
    width:260px;
    height:100vh;
    position:fixed;
    background:linear-gradient(180deg,var(--primary),var(--accent));
    padding:25px;
    color:#fff;
}
.sidebar a {
    display:flex;
    gap:12px;
    padding:12px;
    margin-bottom:12px;
    color:#dce6ff;
    text-decoration:none;
    border-radius:8px;
}
.sidebar a.active,
.sidebar a:hover {
    background:rgba(255,255,255,.15);
    color:#fff;
}
.main-content {
    margin-left:260px;
    padding:25px;
    width:100%;
}
.topbar {
    background:#fff;
    padding:18px 24px;
    border-radius:14px;
    box-shadow:0 4px 14px rgba(0,0,0,.08);
    display:flex;
    justify-content:space-between;
    margin-bottom:25px;
}
.card-box {
    background:#fff;
    padding:22px;
    border-radius:14px;
    box-shadow:0 4px 16px rgba(0,0,0,.05);
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="mb-4 text-center">
        <img src="images/LOGO (2).png" width="60">
        <h2 style="font-size:20px;margin-top:10px;">Drowning<br>Detection</h2>
    </div>

    <a href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a>
    <a href="detection.php"><i class="fas fa-video"></i> Real-Time Detection</a>
    <a href="logs.php"><i class="fas fa-list"></i> Detection Logs</a>
    <a href="settings.php" class="active"><i class="fas fa-cog"></i> Settings</a>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<div class="main-content">

<!-- HEADER -->
<div class="topbar">
    <div>
        <h4 class="m-0">⚙️ System Settings</h4>
        <small>Camera & Detection Configuration</small>
    </div>
    <div class="fw-semibold">
        <i class="fas fa-user-circle"></i> <?= htmlspecialchars($fullName) ?>
    </div>
</div>

<ul class="nav nav-tabs mb-3">
    <li class="nav-item">
        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#cameraTab">🎥 Cameras</button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#systemTab">⚡ Detection</button>
    </li>
</ul>

<div class="tab-content">

<!-- CAMERA SETTINGS -->
<div class="tab-pane fade show active" id="cameraTab">
<div class="card-box">

<table class="table table-striped">
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>RTSP URL</th>
<th>Active</th>
</tr>
</thead>
<tbody>
<?php foreach ($cameras as $cam): ?>
<tr>
<td><?= $cam['id'] ?></td>
<td><?= htmlspecialchars($cam['camera_name']) ?></td>
<td style="max-width:350px;word-break:break-all;">
    <?= htmlspecialchars($cam['rtsp_url']) ?>
</td>
<td>
<?= $cam['is_active']
    ? '<span class="badge bg-success">Yes</span>'
    : '<span class="badge bg-secondary">No</span>' ?>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

</div>
</div>

<!-- SYSTEM SETTINGS -->
<div class="tab-pane fade" id="systemTab">
<div class="card-box">

<form method="post" action="update_system_settings.php">

<label class="fw-bold">Alert Sensitivity</label>
<select name="alert_sensitivity" class="form-select mb-3">
<option <?= $settings['alert_sensitivity']=='Low'?'selected':'' ?>>Low</option>
<option <?= $settings['alert_sensitivity']=='Medium'?'selected':'' ?>>Medium</option>
<option <?= $settings['alert_sensitivity']=='High'?'selected':'' ?>>High</option>
</select>

<div class="form-check">
<input class="form-check-input" type="checkbox" name="notify_sound" <?= $settings['notify_sound']?'checked':'' ?>>
<label class="form-check-label">Enable Sound Alert</label>
</div>

<div class="row mt-3">
<div class="col">
<label>Pool Depth (m)</label>
<input type="number" step="0.1" name="pool_depth" class="form-control" value="<?= $settings['pool_depth'] ?>">
</div>
<div class="col">
<label>Camera Height (m)</label>
<input type="number" step="0.1" name="camera_height" class="form-control" value="<?= $settings['camera_height'] ?>">
</div>
</div>

<button class="btn btn-primary mt-4">Save Settings</button>

</form>

</div>
</div>

</div>

<footer class="text-center mt-4 text-muted">
© 2025 Cavite State University - Bacoor Campus
</footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
