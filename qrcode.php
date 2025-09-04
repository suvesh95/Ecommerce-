<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Scan QR Code</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container center">
    <div class="badge">Step 2 of 4</div>
    <h1>Scan to Pay</h1>
    <p class="subtitle">Use your UPI app to scan this code and then continue.</p>
    <div class="qr">
      <img src="qrcode.jpg" alt="QR Code">
    </div>
    <div class="actions" style="justify-content:center; margin-top:16px">
      <a class="ghost" href="details.php">Next → Enter Details</a>
      <a class="ghost" href="logout.php">Logout</a>
    </div>
  </div>
</body>
</html>
