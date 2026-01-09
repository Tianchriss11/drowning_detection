<?php
session_start();
include 'db_connect.php';

// Only allow logged-in users (improve with role-check if needed)
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: settings.php");
    exit();
}

// sanitize + validate
$alert_sensitivity = in_array($_POST['alert_sensitivity'] ?? '', ['Low','Medium','High']) ? $_POST['alert_sensitivity'] : 'Medium';
$notify_email = isset($_POST['notify_email']) ? 1 : 0;
$notify_sound = isset($_POST['notify_sound']) ? 1 : 0;
$notify_screen = isset($_POST['notify_screen']) ? 1 : 0;
$start_time = $_POST['start_time'] ?? '06:00';
$end_time = $_POST['end_time'] ?? '22:00';
$access_level_default = in_array($_POST['access_level_default'] ?? '', ['Admin','Supervisor','Viewer']) ? $_POST['access_level_default'] : 'Admin';
$system_mode = in_array($_POST['system_mode'] ?? '', ['Active','Maintenance','Offline']) ? $_POST['system_mode'] : 'Active';
$pool_depth = is_numeric($_POST['pool_depth'] ?? null) ? (float)$_POST['pool_depth'] : 1.8;
$camera_height = is_numeric($_POST['camera_height'] ?? null) ? (float)$_POST['camera_height'] : 3.0;

// Upsert: update existing row (id=1) or insert if missing
$check = $conn->prepare("SELECT id FROM system_settings WHERE id = 1");
$check->execute();
$res = $check->get_result();

if ($res->num_rows > 0) {
    $stmt = $conn->prepare("UPDATE system_settings SET alert_sensitivity=?, notify_email=?, notify_sound=?, notify_screen=?, start_time=?, end_time=?, access_level_default=?, system_mode=?, pool_depth=?, camera_height=? WHERE id = 1");
    $stmt->bind_param("siiisssidd",
        $alert_sensitivity,
        $notify_email,
        $notify_sound,
        $notify_screen,
        $start_time,
        $end_time,
        $access_level_default,
        $system_mode,
        $pool_depth,
        $camera_height
    );
    $stmt->execute();
} else {
    $stmt = $conn->prepare("INSERT INTO system_settings (id, alert_sensitivity, notify_email, notify_sound, notify_screen, start_time, end_time, access_level_default, system_mode, pool_depth, camera_height) VALUES (1,?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("siiisssidd",
        $alert_sensitivity,
        $notify_email,
        $notify_sound,
        $notify_screen,
        $start_time,
        $end_time,
        $access_level_default,
        $system_mode,
        $pool_depth,
        $camera_height
    );
    $stmt->execute();
}

header("Location: settings.php?saved=1");
exit();
