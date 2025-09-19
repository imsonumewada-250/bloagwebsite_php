<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    if (strlen($username) < 3 || strlen($password) < 4) {
        $error = 'Username must be >=3 chars and password >=4 chars.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('INSERT INTO users (username,password) VALUES (?,?)');
        $stmt->bind_param('ss', $username, $hash);
        if ($stmt->execute()) {
            header('Location: login.php');
            exit;
        } else {
            if ($conn->errno === 1062) $error = 'Username already taken.';
            else $error = 'Error: ' . $conn->error;
        }
    }
}
include 'header.php';
?>
<div class="form-card">
  <h2>Register</h2>
  <?php if(!empty($error)): ?><p class="msg error"><?= e($error) ?></p><?php endif; ?>
  <form method="post" class="form">
    <input name="username" type="text" placeholder="Username" required>
    <input name="password" type="password" placeholder="Password" required>
    <button type="submit" class="btn">Register</button>
  </form>
  <p class="muted">Already have an account? <a href="login.php">Login</a></p>
</div>
<?php include 'footer.php'; ?>