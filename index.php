<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Drowning Detection System | Cavite State University - Bacoor Campus</title>

<!-- Icons + Fonts -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: radial-gradient(circle at top, #0d6efd 0%, #001e3c 100%);
    overflow-x: hidden;
    color: white;
}

/* Floating Bubbles (same aesthetic as login) */
.bubbles::before, .bubbles::after {
    content: "";
    position: fixed;
    width: 450px;
    height: 450px;
    background: rgba(255,255,255,0.12);
    filter: blur(120px);
    border-radius: 50%;
    z-index: -1;
}
.bubbles::before { top: -120px; left: -120px; }
.bubbles::after { bottom: -120px; right: -120px; }

/* Modern Glass Header */
.top-header {
    width: 100%;
    padding: 18px 20px;
    background: rgba(255,255,255,0.1);
    border-bottom: 1px solid rgba(255,255,255,0.25);
    backdrop-filter: blur(12px);
    position: fixed;
    top: 0;
    z-index: 1000;
    text-align: center;
    font-weight: 600;
    font-size: 1.2rem;
    letter-spacing: .8px;
}

/* HERO SECTION */
.hero {
    height: 100vh;
    display: flex;
    align-items: center;
    text-align: center;
    padding: 0 25px;
    position: relative;
    margin-top: 60px;
}

.hero h1 {
    font-size: 3.5rem;
    font-weight: 700;
    text-shadow: 0 4px 25px rgba(0,0,0,0.4);
}

.hero p {
    font-size: 1.25rem;
    margin-top: 15px;
    opacity: 0.95;
    max-width: 750px;
    margin-left: auto;
    margin-right: auto;
}

/* CTA BUTTON */
.btn-main {
    margin-top: 30px;
    background: linear-gradient(135deg, #1a73e8, #1565c0);
    padding: 14px 36px;
    border-radius: 40px;
    font-size: 1.2rem;
    color: #fff;
    font-weight: 600;
    letter-spacing: 0.5px;
    box-shadow: 0 6px 18px rgba(26,115,232,0.45);
    transition: 0.3s;
    border: none;
}

.btn-main:hover {
    transform: translateY(-4px) scale(1.05);
    box-shadow: 0 8px 22px rgba(26,115,232,0.6);
}

/* SECTION TITLE */
.section-title {
    font-size: 2.4rem;
    font-weight: 700;
    margin-bottom: 18px;
}

/* GLASS CONTENT BOX */
.glass-box {
    background: rgba(255,255,255,0.15);
    border-radius: 22px;
    padding: 40px 35px;
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.25);
    box-shadow: 0 8px 25px rgba(0,0,0,0.25);
    margin-bottom: 40px;
}

/* FEATURE CARDS */
.feature-box {
    background: rgba(255,255,255,0.15);/* Enhanced Module Feature Boxes */
.module-box {
    height: 100%;
    min-height: 330px;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    padding: 30px 25px;
    border-radius: 22px;
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.25);
    backdrop-filter: blur(14px);
    text-align: center;
    box-shadow: 0 8px 25px rgba(0,0,0,0.25);
    transition: 0.35s ease;
}

.module-box i {
    font-size: 60px;
    margin-bottom: 18px;
    color: #7cc8ff;
}

.module-box h5 {
    font-size: 1.25rem;
    margin-bottom: 12px;
    font-weight: 600;
}

.module-box p {
    font-size: 0.95rem;
    opacity: 0.92;
    line-height: 1.45;
}

/* Hover effect: lift + glow */
.module-box:hover {
    transform: translateY(-10px) scale(1.03);
    box-shadow: 0 12px 28px rgba(0,0,0,0.35);
    border-color: rgba(255,255,255,0.35);
}

    border-radius: 22px;
    padding: 35px 28px;
    text-align: center;
    border: 1px solid rgba(255,255,255,0.25);
    backdrop-filter: blur(10px);
    transition: 0.3s ease;
}

.feature-box:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 28px rgba(0,0,0,0.3);
}

.feature-box i {
    font-size: 55px;
    margin-bottom: 20px;
    color: #80c7ff;
}

.feature-box h5 {
    font-size: 1.35rem;
    font-weight: 600;
}

/* FOOTER */
footer {
    background: rgba(255,255,255,0.15);
    border-top: 1px solid rgba(255,255,255,0.25);
    backdrop-filter: blur(10px);
    padding: 25px 10px;
    color: #fff;
    margin-top: 80px;
}
footer a {
    color: #ffd500;
    font-weight: 600;
    text-decoration: none;
}

/* UPDATED STICKY HEADER WITH LOGO */
.top-header {
    width: 100%;
    padding: 12px 20px;
    background: rgba(255,255,255,0.1);
    border-bottom: 1px solid rgba(255,255,255,0.25);
    backdrop-filter: blur(12px);
    position: fixed;
    top: 0;
    left: 0;
    z-index: 1000;

    display: flex;
    justify-content: center;
}

/* Header inner container */
.header-content {
    display: flex;
    align-items: center;
    gap: 12px;
}

/* Logo size */
.header-logo {
    width: 45px;
    height: 45px;
    object-fit: contain;
}

/* Header title next to logo */
.header-title {
    font-weight: 600;
    font-size: 1.2rem;
    letter-spacing: .8px;
    color: white;
}

</style>
</head>

<body>

<div class="bubbles"></div>

<div class="top-header">
    <div class="header-content">
        <img src="images\LOGO (2).png" alt="Logo" class="header-logo">
        <span class="header-title">Smart Surveillance Alert System for Drowning Detection</span>
    </div>
</div>


<!-- HERO -->
<section class="hero" style="
  width: 100%;
  height: 100vh;
  background: linear-gradient(rgba(0, 37, 79, 0.55), rgba(0, 37, 79, 0.55)),
              url('istockphoto-598559462-612x612.jpg') center/cover no-repeat;
  display: flex;
  align-items: center;
  text-align: center;
  padding: 40px;
  color: #fff;
">
  <div class="container">
    <h1 style="font-size: 3rem; font-weight: 700; margin-bottom: 15px;">
      Instant Detection. Immediate Action.
    </h1>

    <p style="font-size: 1.2rem; max-width: 750px; margin: 0 auto 30px; line-height: 1.6;">
      Experience AI-powered real-time pool monitoring with smart alerts designed
      to prevent drowning incidents before they become fatal.
      <br> Advanced CCTV + AI + Rapid Response System.
    </p>

    <a href="login.php" class="btn-main" style="
      padding: 14px 35px;
      background: #0d6efd;
      color: white;
      border-radius: 50px;
      font-size: 1.1rem;
      font-weight: 600;
      text-decoration: none;
      transition: 0.3s;
    ">Get Started</a>
  </div>
</section>


<!-- MISSION SECTION -->
<section class="container py-5">
  <div class="glass-box text-center">
    <h2 class="section-title">Our Mission</h2>
    <p style="font-size:1.15rem; opacity:0.9;">
      To enhance swimming pool safety through intelligent, real-time drowning detection,
      ensuring faster emergency response and saving lives through precision AI surveillance.
    </p>
  </div>
</section>

<!-- SYSTEM MODULES / FEATURES -->
<section class="container py-5">
    <h2 class="section-title text-center mb-4">System Core Modules</h2>

    <div class="row g-4">

        <!-- Smart Monitoring Module -->
        <div class="col-md-6 col-lg-3">
            <div class="feature-box module-box">
                <i class="fas fa-video"></i>
                <h5>Smart Monitoring & Video Analytics</h5>
                <p>
                    Captures live video and uses intelligent analytics to detect abnormal movements
                    and potential drowning incidents through continuous AI-powered surveillance.
                </p>
            </div>
        </div>

        <!-- Decision & Notification Module -->
        <div class="col-md-6 col-lg-3">
            <div class="feature-box module-box">
                <i class="fas fa-bell"></i>
                <h5>Decision & Notification</h5>
                <p>
                    Evaluates detected events and automatically sends alerts to lifeguards and staff,
                    ensuring rapid response and immediate life-saving actions.
                </p>
            </div>
        </div>

        <!-- Cloud-Based Data Logging -->
        <div class="col-md-6 col-lg-3">
            <div class="feature-box module-box">
                <i class="fas fa-cloud"></i>
                <h5>Cloud-Based Data Logging</h5>
                <p>
                    Stores alerts, logs, and system activity securely in the cloud for long-term
                    access, backup, analytics, and enhanced collaboration among safety personnel.
                </p>
            </div>
        </div>

        <!-- System Settings -->
        <div class="col-md-6 col-lg-3">
            <div class="feature-box module-box">
                <i class="fas fa-cog"></i>
                <h5>System Settings & Configuration</h5>
                <p>
                    Allows authorized users to customize camera settings, alert sensitivity,
                    notification rules, and user access to match pool safety requirements.
                </p>
            </div>
        </div>

    </div>
</section>

<!-- ABOUT BOX -->
<section class="container py-5">
  <div class="glass-box text-center">
    <h2 class="section-title">About the Project</h2>
    <p style="font-size:1.1rem; max-width:750px; margin:auto; opacity:0.9;">
      Created by BS Computer Science students of 
      <strong>Cavite State University – Bacoor Campus</strong>, this system combines
      artificial intelligence, CCTV analytics, and automated alerts to enhance
      aquatic safety in public and private swimming facilities.
      <br><br>
      The goal: reduce drowning accidents and empower lifeguards with faster,
      smarter visual intelligence.
    </p>
  </div>
</section>

<!-- FOOTER -->
<footer>
    © 2025 Cavite State University - Bacoor Campus | 
    <a href="learnmore.php">Learn more</a>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
