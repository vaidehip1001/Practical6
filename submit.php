<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Input sanitization
    $fullname = htmlspecialchars(trim($_POST['fullname']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = htmlspecialchars(trim($_POST['password']));

    if (empty($fullname) || empty($email) || empty($password)) {
        echo "<h3 style='color:red; text-align:center;'>Error: All fields are required!</h3>";
        echo "<p style='text-align:center;'><a href='register.html'>Go Back</a></p>";
        exit;
    }

    // Store data in a file
    $data = "Name: $fullname | Email: $email | Password: $password\n";
    file_put_contents("data.txt", $data, FILE_APPEND);

    // Redirect to success page
    header("Location: success.php?name=" . urlencode($fullname));
    exit;
} else {
    echo "Invalid request method!";
}
?>