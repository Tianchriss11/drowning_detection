<?php
session_start();
include 'db_connect.php';

$id = (int)$_POST['id'];
$name = $_POST['name'];
$stream_url = $_POST['stream_url'];
$location = $_POST['location'] ?? '';
$is_active = isset($_POST['is_active']) ? 1 : 0;

$stmt = $conn->prepare("
    UPDATE cameras 
    SET name=?, stream_url=?, location=?, is_active=?
    WHERE id=?
");
$stmt->bind_param("sssii", $name, $stream_url, $location, $is_active, $id);
$stmt->execute();

header("Location: settings.php");
exit();
