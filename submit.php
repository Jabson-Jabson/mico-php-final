<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['full_name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $message = htmlspecialchars($_POST['message']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Form Submitted</title>
  <link rel="stylesheet" href="css/bootstrap.css"> <!-- თუ გაქვს -->
</head>
<body>
  <div style="text-align:center; margin-top: 100px;">
    <h2>Your form is submitted ✅</h2>
    <p>Thank you, <strong><?php echo $name; ?></strong>! We received your message.</p>
    <a href="index.php">⬅ Back to Home</a>
  </div>
</body>
</html>