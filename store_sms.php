<?php
require 'db/config.php';

$API_SECRET = 's3cr3tT0k3n123';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo "Only POST allowed";
    exit;
}

$secret = $_POST['secret'] ?? '';
$sender = $_POST['sender'] ?? '';
$trxid = $_POST['trxid'] ?? '';
$amount = $_POST['amount'] ?? '';
$sms = $_POST['sms'] ?? '';

if ($secret !== $API_SECRET) {
    http_response_code(403);
    echo "Invalid API key";
    exit;
}

if (empty($sender) || empty($trxid) || empty($amount)) {
    http_response_code(400);
    echo "Missing parameters";
    exit;
}

// Insert if trxid not exists
$stmt = $conn->prepare("INSERT INTO bkash_payments (sender, trxid, amount, sms) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $sender, $trxid, $amount, $sms);

if ($stmt->execute()) {
    echo "Payment saved successfully";
} else {
    if ($conn->errno === 1062) { // Duplicate trxid
        echo "Duplicate transaction ID";
    } else {
        http_response_code(500);
        echo "Database error: " . $conn->error;
    }
}

$stmt->close();
$conn->close();
?>
