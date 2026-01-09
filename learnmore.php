<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Learn More | Drowning Detection System</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f4f6f9;
      margin: 0;
    }

    header {
      background: linear-gradient(135deg, #0d6efd, #004aad);
      color: #fff;
      padding: 60px 20px;
      text-align: center;
    }

    header h1 {
      font-weight: 700;
      font-size: 2.5rem;
    }

    header p {
      font-size: 1.1rem;
      margin-top: 10px;
    }

    .content-section {
      max-width: 1000px;
      margin: 50px auto;
      padding: 20px;
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .content-section h2 {
      color: #0d6efd;
      font-weight: 600;
      margin-bottom: 15px;
    }

    .content-section p {
      line-height: 1.8;
      color: #444;
      margin-bottom: 20px;
    }

    .feature-list {
      list-style: none;
      padding: 0;
    }

    .feature-list li {
      background: #e9f2ff;
      border-left: 5px solid #0d6efd;
      padding: 15px;
      margin-bottom: 10px;
      border-radius: 6px;
    }

    .technologies {
      background-color: #e9f2ff;
      border-radius: 10px;
      padding: 20px;
      margin-top: 20px;
    }

    .technologies i {
      color: #0d6efd;
      margin-right: 10px;
    }

    /* Demo Preview Section */
    .demo-section {
      margin-top: 40px;
      text-align: center;
    }

    .demo-section video,
    .demo-section img {
      width: 100%;
      max-width: 800px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    .demo-caption {
      margin-top: 15px;
      font-style: italic;
      color: #666;
    }

    .back-btn {
      display: inline-block;
      margin-top: 40px;
      background-color: #0d6efd;
      color: #fff;
      padding: 10px 25px;
      border-radius: 30px;
      text-decoration: none;
      transition: 0.3s;
    }

    .back-btn:hover {
      background-color: #0b5ed7;
      transform: scale(1.05);
    }

    footer {
      text-align: center;
      padding: 20px;
      background-color: #0d6efd;
      color: #fff;
      margin-top: 50px;
    }

    footer a {
      color: #ffc107;
      text-decoration: none;
    }

    footer a:hover {
      text-decoration: underline;
    }
  </style>
</head>

<body>

  <header>
    <h1>About the Smart Surveillance Alert System</h1>
    <p>AI-Powered Drowning Detection Using CCTV Cameras</p>
  </header>

  <div class="content-section">
    <h2>🎯 Project Overview</h2>
    <p>
      The <strong>Smart Surveillance Alert System for Drowning Detection</strong> is an innovative safety monitoring solution
      that uses artificial intelligence (AI) and CCTV cameras to detect drowning incidents in swimming pools and aquatic areas in real-time.
      It helps lifeguards and staff respond immediately to emergencies by providing automated visual and sound alerts.
    </p>

    <h2>📘 Objectives</h2>
    <ul class="feature-list">
      <li>Detect potential drowning situations using AI-based video analysis.</li>
      <li>Provide real-time monitoring via CCTV cameras integrated into the system.</li>
      <li>Automatically generate alerts when a drowning pattern is detected.</li>
      <li>Store detection data for post-event analysis and safety improvement.</li>
    </ul>

    <h2>🧠 System Features</h2>
    <ul class="feature-list">
      <li><strong>AI-Based Detection:</strong> Utilizes YOLOv5 for identifying drowning motion patterns in real-time video streams.</li>
      <li><strong>Multi-Camera Support:</strong> Integrates multiple CCTV feeds for wider pool coverage.</li>
      <li><strong>Automated Alerts:</strong> Plays an alarm and notifies staff when a potential incident occurs.</li>
      <li><strong>Data Logging:</strong> Keeps track of detection timestamps and camera sources.</li>
      <li><strong>Cloud Storage:</strong> Ensures safe, remote access to historical data and AI model improvements.</li>
    </ul>

    <div class="technologies">
      <h2>⚙️ Technologies Used</h2>
      <p><i class="fas fa-brain"></i> YOLOv5 - Deep Learning for Object and Motion Detection</p>
      <p><i class="fas fa-camera"></i> CCTV Cameras - Real-Time Surveillance Input</p>
      <p><i class="fas fa-code"></i> PHP, HTML, CSS, JavaScript, Bootstrap - Web Application Interface</p>
      <p><i class="fas fa-database"></i> MySQL & Cloud SQL - Detection Logs and User Data</p>
      <p><i class="fas fa-cloud"></i> Google Cloud / Firebase - Storage and Authentication</p>
    </div>

    <h2>🚀 Future Enhancements</h2>
    <p>
      Upcoming versions of this system aim to incorporate underwater motion sensors, 
      mobile alert integration, and improved model accuracy for different lighting and weather conditions.
    </p>

    <a href="index.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back to Home</a>
  </div>

  <footer>
    © 2025 Cavite State University - Bacoor Campus | <a href="index.php">Return to Homepage</a>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
