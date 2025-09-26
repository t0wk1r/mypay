<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>bKash Payment Verification</title>
</head>
<body>
    <h2>bKash Payment Verification</h2>
    <form action="verify.php" method="post">
        <label for="bkash_number">bKash Number:</label><br>
        <input type="text" id="bkash_number" name="bkash_number" required><br><br>

        <label for="trxid">Transaction ID (TrxID):</label><br>
        <input type="text" id="trxid" name="trxid" required><br><br>

        <input type="submit" value="Verify Payment">
    </form>
</body>
</html>
