<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Secure password hash
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Prepared statement to avoid SQL injection
    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $hashedPassword);

    if ($stmt->execute()) {
        echo "<p class='success-msg'>User registered successfully! <a href='login.php'>Login</a></p>";
    } else {
        echo "<p class='error-msg'>Error: " . $conn->error . "</p>";
    }
}
?>

<div class="form-container">
    <h2>Register</h2>
    <form method="POST" class="form-box">
        <input type="text" name="username" placeholder="Enter Username" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit">Register</button>
    </form>
</div>
