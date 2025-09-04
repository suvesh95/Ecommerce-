<?php
session_start();
require_once "db.php";
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_SESSION['user'];
    $name = trim($_POST['name'] ?? '');
    $amount = $_POST['amount'] ?? '';
    $transaction = trim($_POST['transaction'] ?? '');

    if ($name === '' || $amount === '' || $transaction === '') {
        $errors[] = "All fields are required.";
    }

    if (!$errors) {
        $stmt = $conn->prepare("INSERT INTO payments (username, name, amount, transaction) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssds", $username, $name, $amount, $transaction);
        if ($stmt->execute()) {
            $_SESSION['payment'] = [
                'name' => $name,
                'amount' => $amount,
                'transaction' => $transaction
            ];
            header("Location: success.php");
            exit();
        } else {
            $errors[] = "Failed to save payment. Please try again.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payment Details</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <div class="badge">Step 3 of 4</div>
    <h1>Enter Payment Details</h1>
    <p class="subtitle">Fill your details after completing the payment.</p>

    <?php if ($errors): ?>
      <div class="badge error">⚠️ <?php echo htmlspecialchars(implode(' ', $errors)); ?></div>
    <?php endif; ?>

    <form method="post">
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="name" placeholder="Your full name" required>
      </div>
      <div class="form-group">
        <label>Amount (₹)</label>
        <input type="number" name="amount" placeholder="100.00" step="0.01" min="0" required>
      </div>
      <div class="form-group">
        <label>Transaction ID</label>
        <input type="text" name="transaction" placeholder="e.g., UPI1234XXXX" required>
      </div>
      <button type="submit">Submit Details</button>
    </form>

    <div class="actions" style="margin-top:14px">
      <a class="ghost" href="qrcode.php">← Back to QR</a>
      <a class="ghost" href="logout.php">Logout</a>
    </div>
  </div>
</body>
</html>
