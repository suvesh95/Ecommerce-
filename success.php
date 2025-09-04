<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }
if (!isset($_SESSION['payment'])) { header("Location: details.php"); exit(); }
$p = $_SESSION['payment'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payment Successful</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container center">
    <div class="badge success">Step 4 of 4</div>
    <h1>Payment Successful ✅</h1>
    <p class="subtitle">Thanks for your payment, <strong><?php echo htmlspecialchars($p['name']); ?></strong>.</p>
    <hr>
    <p class="small">Amount Paid: <strong>₹<?php echo htmlspecialchars($p['amount']); ?></strong></p>
    <p class="small">Transaction ID: <strong><?php echo htmlspecialchars($p['transaction']); ?></strong></p>
    <div class="actions" style="justify-content:center; margin-top:16px">
      <a class="ghost" href="qrcode.php">← Back to QR</a>
      <a class="ghost" href="logout.php">Logout</a>
    </div>
  </div>
</body>
</html>
