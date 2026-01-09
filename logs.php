<?php
session_start();
include 'db_connect.php';

// Redirect if not logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

// Fetch name for dashboard
$query = $conn->prepare("SELECT firstname, lastname FROM users WHERE email = ? LIMIT 1");
$query->bind_param("s", $email);
$query->execute();
$result = $query->get_result();
$user = $result->fetch_assoc();
$query->close();

$firstName = $user['firstname'] ?? '';
$lastName  = $user['lastname'] ?? '';
$fullName = trim($firstName . " " . $lastName);

// Fetch logs from database
$query = "SELECT * FROM alerts ORDER BY alert_time DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Detection Logs | Drowning Detection System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: #eef3ff;
    display: flex;
}

/* Sidebar */
.sidebar {
    width: 260px;
    height: 100vh;
    position: fixed;
    background: linear-gradient(180deg, #0b63ff, #1a2e8a);
    padding: 25px;
    color: #fff;
    box-shadow: 3px 0 15px rgba(0,0,0,0.2);
}

.sidebar h2 {
    font-size: 22px;
    font-weight: 700;
    text-align: center;
    margin-bottom: 35px;
    line-height: 28px;
}

.sidebar a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 15px;
    font-size: 15px;
    text-decoration: none;
    color: #dce6ff;
    border-radius: 8px;
    margin-bottom: 10px;
    transition: 0.3s;
}

.sidebar a.active,
.sidebar a:hover {
    background: rgba(255,255,255,0.15);
    color: #fff;
    transform: translateX(6px);
}

/* Main Content */
.main-content {
    margin-left: 260px;
    padding: 25px;
    width: 100%;
}

.topbar {
    background: #ffffff;
    padding: 18px 28px;
    border-radius: 14px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 35px;
}

.topbar h4 {
    margin: 0;
    font-weight: 600;
    color: #1b2b52;
    font-size: 20px;
}

.topbar .user-info {
    font-weight: 600;
    color: #2c3e75;
    font-size: 15px;
}


table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

table th, table td {
    text-align: center;
    padding: 12px;
    border-bottom: 1px solid #eee;
}

table th {
    background: #0b63ff;
    color: #fff;
    font-weight: 600;
}

.search-box {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
}

.search-box input {
    width: 50%;
}

footer {
    text-align: center;
    color: #777;
    margin-top: 40px;
    padding-bottom: 20px;
    font-size: 14px;
}

/* Logo container */
.logo-box {
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin-bottom: 35px;
    text-align: left;
}

/* Logo image */
.logo-box img {
    width: 50px;
    height: 50px;
    object-fit: contain;
    filter: drop-shadow(0 2px 3px rgba(0,0,0,0.2));
}

/* Adjust title next to logo */
.logo-box h2 {
    font-size: 20px;
    margin: 0;
    line-height: 22px;
    text-align: left;
}

</style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">

    <!-- Logo + Title -->
    <div class="logo-box">
        <img src="images/LOGO (2).png" alt="Logo">
        <h2>Drowning<br>Detection</h2>
    </div>

    <a href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a>
    <a href="detection.php"><i class="fas fa-video"></i> Real-Time Detection</a>
    <a href="logs.php" class="active"><i class="fas fa-list"></i> Detection Logs</a>
    <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>


<div class="main-content">
    <div class="topbar">
        <h4>📜 Detection Logs</h4>
        <div class="user-info"><i class="fas fa-user"></i> <?php echo $fullName; ?></div>
    </div>

    <div class="logs-container">
        <div class="search-box">
            <input type="text" id="searchInput" class="form-control" placeholder="🔍 Search logs...">
            <button class="btn btn-success" onclick="exportTableToCSV('detection_logs.csv')">
                <i class="fas fa-file-csv"></i> Export CSV
            </button>
        </div>

        <table id="logsTable">
    <thead>
        <tr>
            <th>ID</th>
            <th>Camera</th>
            <th>Alert Message</th>
            <th>Status</th>
            <th>Confidence</th>
            <th>Alert Time</th>
        </tr>
    </thead>
    <tbody>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id']; ?></td>

            <td><?= htmlspecialchars($row['camera_id']); ?></td>

            <td><?= htmlspecialchars($row['alert_message']); ?></td>

            <td>
                <?php if (strtolower($row['status']) === 'ongoing'): ?>
                    <span class="badge bg-danger">Ongoing</span>
                <?php else: ?>
                    <span class="badge bg-success">Resolved</span>
                <?php endif; ?>
            </td>

            <td>
                <?= round($row['confidence'] * 100, 2); ?>%
            </td>

            <td><?= $row['alert_time']; ?></td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

    </div>

    <footer>
        © 2025 Cavite State University - Bacoor Campus | Smart Drowning Detection & Alert System
    </footer>
</div>

<script>
document.getElementById('searchInput').addEventListener('keyup', function () {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#logsTable tbody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});

function exportTableToCSV(filename) {
    const rows = document.querySelectorAll("#logsTable tr");
    let csv = [];
    rows.forEach(row => {
        const cols = row.querySelectorAll("td, th");
        const rowData = Array.from(cols).map(col => col.innerText);
        csv.push(rowData.join(","));
    });
    const csvFile = new Blob([csv.join("\n")], { type: "text/csv" });
    const downloadLink = document.createElement("a");
    downloadLink.download = filename;
    downloadLink.href = URL.createObjectURL(csvFile);
    downloadLink.click();
}
</script>

</body>
</html>
