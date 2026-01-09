<?php
include 'db_connect.php';
session_start();

// SIGN UP
if (isset($_POST['signUp'])) {
    $firstname = trim($_POST['fName']);
    $lastname  = trim($_POST['lName']);
    $email     = trim($_POST['email']);
    $password  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check for empty fields
    if (empty($firstname) || empty($lastname) || empty($email) || empty($_POST['password'])) {
        echo "<script>alert('All fields are required!'); window.location='login.php';</script>";
        exit();
    }

    // CHECK IF EMAIL EXISTS
    $checkEmail = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $checkEmail->bind_param("s", $email);
    $checkEmail->execute();
    $result = $checkEmail->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Email already exists!'); window.location='login.php';</script>";
        exit();
    }

    // INSERT NEW USER (without role)
    $insert = $conn->prepare("INSERT INTO users (firstname, lastname, email, password) 
                              VALUES (?, ?, ?, ?)");
    $insert->bind_param("ssss", $firstname, $lastname, $email, $password);

    if ($insert->execute()) {
        echo "<script>alert('Account created successfully! Please login.'); window.location='login.php';</script>";
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}


// SIGN IN
if (isset($_POST['signIn'])) {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // If user exists
    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {

            // LOGIN SUCCESS - STORE SESSION
            $_SESSION['user_id']    = $row['Id'];
            $_SESSION['firstname']  = $row['firstname'];
            $_SESSION['lastname']   = $row['lastname'];
            $_SESSION['name']       = $row['firstname'] . " " . $row['lastname'];
            $_SESSION['email']      = $row['email'];

            header("Location: dashboard.php");
            exit();

        } else {
            echo "<script>alert('Incorrect password!'); window.location='login.php';</script>";
        }

    } else {
        echo "<script>alert('No account found with that email!'); window.location='login.php';</script>";
    }
}
?>
