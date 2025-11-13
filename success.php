<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Registration Successful</title>
  <style>
    body {
      text-align: center;
      background: #e8f5e9;
      font-family: Arial;
    }
    h2 {
      color: #2e7d32;
    }
    a {
      color: #1b5e20;
      text-decoration: none;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <h2>Registration Successful 🎉</h2>
  <p>Thank you, <?php echo htmlspecialchars($_GET['name']); ?>, for registering!</p>
  <p>Your data has been saved successfully.</p>
  <a href="register.html">Register Another User</a>
</body>
</html>