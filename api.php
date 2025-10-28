<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $mobile = $_POST['mobile'] ?? '';

    $stmt = $conn->prepare("INSERT INTO users (name, email, mobile) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $mobile);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Data stored successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to store data"]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
}
?>
