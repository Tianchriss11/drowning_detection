<?php
include 'db_connect.php';
session_start();

// Check if AI sends detection data
if (isset($_POST['status']) && $_POST['status'] == "drowning_detected") {

    $cameraID = $_POST['camera_id'] ?? "CAM1";

    // Save alert in DB
    $stmt = $conn->prepare("INSERT INTO alerts (camera_id, alert_message, status) VALUES (?,?,?)");
    $msg = "Possible drowning detected at Camera " . $cameraID;
    $stat = "Emergency";

    $stmt->bind_param("sss", $cameraID, $msg, $stat);
    $stmt->execute();

    // Send response back to the front-end
    echo json_encode([
        "alert" => true,
        "message" => $msg
    ]);
    exit();
}

echo json_encode(["alert" => false]);
?>
