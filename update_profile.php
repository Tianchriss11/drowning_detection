<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];
$firstname = trim($_POST['firstname']);
$lastname  = trim($_POST['lastname']);
$new_password = $_POST['password'] ?? '';

// Update name only
if (empty($new_password)) {
    $stmt = $conn->prepare("UPDATE users SET firstname=?, lastname=? WHERE email=?");
    $stmt->bind_param("sss", $firstname, $lastname, $email);

    if ($stmt->execute()) {
        // ✅ UPDATE SESSION
        $_SESSION['firstname'] = $firstname;
        $_SESSION['lastname']  = $lastname;

        header("Location: settings.php?success=profile_updated");
        exit();
    } else {
        header("Location: settings.php?error=update_failed");
        exit();
    }
}

// Update name + password
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("UPDATE users SET firstname=?, lastname=?, password=? WHERE email=?");
$stmt->bind_param("ssss", $firstname, $lastname, $hashed_password, $email);

if ($stmt->execute()) {
    $_SESSION['firstname'] = $firstname;
    $_SESSION['lastname']  = $lastname;

    header("Location: settings.php?success=password_updated");
} else {
    header("Location: settings.php?error=update_failed");
}
exit();
