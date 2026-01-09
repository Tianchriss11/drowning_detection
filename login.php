<?php
session_start();

// Allow login page to show even if session exists
$alreadyLoggedIn = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Drowning Detection System | Login</title>

  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

  <style>
    /* --- Floating Back Button --- */
    .back-home-btn {
      position: fixed;
      top: 20px;
      left: 20px;
      padding: 10px 18px;
      background: rgba(255, 255, 255, 0.35);
      backdrop-filter: blur(10px);
      border-radius: 12px;
      font-size: 15px;
      font-weight: 600;
      color: #000;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 8px;
      z-index: 999;
      transition: 0.25s ease;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .back-home-btn:hover {
      transform: translateY(-3px);
      background: rgba(255, 255, 255, 0.55);
    }

    /* Animate form appearing */
    .form-box {
      animation: fadeIn 0.8s ease;
      display: flex;
      flex-direction: column;
      align-items: center; /* CENTER EVERYTHING INCLUDING LOGO */
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* input fields */
    .input-field {
      border-radius: 12px;
      background: rgba(255,255,255,0.4);
      backdrop-filter: blur(6px);
      padding-left: 15px;
      margin-bottom: 12px;
    }

    .input-field input {
      font-size: 15px;
    }

    .btn {
      border-radius: 10px;
      letter-spacing: 1px;
      font-weight: 600;
      transition: 0.25s;
    }

    .btn:hover {
      transform: scale(1.03);
    }

    /* LOGO styling */
    .form-logo {
      width: 120px;
      height: auto;
      margin-bottom: 15px;
      margin-top: 5px;
      filter: drop-shadow(0 2px 4px rgba(0,0,0,0.4));
    }

    /* Titles */
    .title {
      font-weight: 800;
      letter-spacing: 1px;
      text-align: center;
      margin-bottom: 5px;
    }

    .subtitle {
      margin-bottom: 20px;
      opacity: 0.9;
      text-align: center;
    }
  </style>
</head>

<body>

  <!-- Floating Back to Home Button -->
  <a href="index.php" class="back-home-btn">
    <i class="fas fa-arrow-left"></i> Back to Home
  </a>

  <!-- Background bubbles -->
  <div class="bubbles"></div>

  <div class="main-container">

    <!-- LOGIN FORM -->
    <div class="form-box" id="signIn">

      <!-- Centered Logo -->
      <img src="images/LOGO (2).png" alt="System Logo" class="form-logo">

      <!-- Updated Text -->
      <h2 class="title">Welcome to the Drowning Detection System</h2>
      <p class="subtitle">Login Portal</p>

      <form method="post" action="register.php">
        <div class="input-field">
          <i class="fas fa-envelope"></i>
          <input type="email" name="email" required placeholder="Enter Email">
        </div>

        <div class="input-field">
          <i class="fas fa-lock"></i>
          <input type="password" name="password" required placeholder="Enter Password">
        </div>

        <input type="submit" class="btn" value="Sign In" name="signIn">
      </form>

      <p class="switch-text">
        Don't have an account?
        <button id="switchToSignUp">Sign Up</button>
      </p>
    </div>

    <!-- SIGN UP FORM -->
    <div class="form-box" id="signup" style="display:none;">

      <!-- Updated Text -->
      <h2 class="title">Create Your Account</h2>
      <p class="subtitle">Register to access the Drowning Detection System</p>

      <form method="post" action="register.php">
        <div class="input-field">
          <i class="fas fa-user"></i>
          <input type="text" name="fName" required placeholder="First Name">
        </div>

        <div class="input-field">
          <i class="fas fa-user"></i>
          <input type="text" name="lName" required placeholder="Last Name">
        </div>

        <div class="input-field">
          <i class="fas fa-envelope"></i>
          <input type="email" name="email" required placeholder="Email">
        </div>

        <div class="input-field">
          <i class="fas fa-lock"></i>
          <input type="password" name="password" required placeholder="Password">
        </div>

        <input type="submit" class="btn" value="Sign Up" name="signUp">
      </form>

      <p class="switch-text">
        Already have an account?
        <button id="switchToSignIn">Sign In</button>
      </p>
    </div>

  </div>

  <footer class="footer">
    <p>© 2025 Cavite State University - Bacoor Campus | Smart Drowning Detection System</p>
  </footer>

  <script>
    // Switch forms script
    document.getElementById("switchToSignUp").onclick = () => {
      document.getElementById("signIn").style.display = "none";
      document.getElementById("signup").style.display = "block";
    };

    document.getElementById("switchToSignIn").onclick = () => {
      document.getElementById("signup").style.display = "none";
      document.getElementById("signIn").style.display = "block";
    };
  </script>

</body>
</html>
