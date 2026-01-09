<?php
session_start();
include 'db_connect.php';
if (!isset($_SESSION['email'])) { header("Location: login.php"); exit(); }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: settings.php"); exit(); }

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($id <= 0) { header("Location: settings.php?err=invalid"); exit(); }

$stmt = $conn->prepare("DELETE FROM cameras WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
header("Location: settings.php?camera_deleted=1");
exit();
