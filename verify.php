<?php
require 'db/config.php';

$bkash_number = $_POST['bkash_number'] ?? '';
$trxid = $_POST['trxid'] ?? '';

if (empty($bkash_number) || empty($trxid)) {
    header("Location: failed.php");
    exit;
}

// Prepare and execute
$stmt = $conn->prepare("SELECT * FROM bkash_payments WHERE trxid = ? AND sender = ?");
$stmt->bind_param("ss", $trxid, $bkash_number);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Payment found
    header("Location: success.php");
} else {
    // Payment not found
    header("Location: failed.php");
}

$stmt->close();
$conn->close();
exit;
?>
