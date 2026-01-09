<?php
session_start();
include 'db_connect.php';

$name = $_POST['name'];
$stream_url = $_POST['stream_url'];
$location = $_POST['location'] ?? '';
$is_active = isset($_POST['is_active']) ? 1 : 0;

$stmt = $conn->prepare("
    INSERT INTO cameras (name, stream_url, location, is_active)
    VALUES (?, ?, ?, ?)
");
$stmt->bind_param("sssi", $name, $stream_url, $location, $is_active);
$stmt->execute();

header("Location: settings.php");
exit();
