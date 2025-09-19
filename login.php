<?php
session_start();
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $stmt = $conn->prepare('SELECT id,password FROM users WHERE username=? LIMIT 1');
    $stmt->bind_param('s',$username);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows===1) {
        $stmt->bind_result($id,$hash);
        $stmt->fetch();
        if (password_verify($password,$hash)) {
            $_SESSION['user_id']=$id;
            $_SESSION['username']=$username;
            header('Location: dashboard.php'); exit;
        }
    }
    $error = 'Invalid username or password.';
}
include 'header.php';
?>
<div class="form-card">
  <h2>Login</h2>
  <?php if(!empty($error)): ?><p class="msg error"><?= e($error) ?></p><?php endif; ?>
  <form method="post" class="form">
    <input name="username" type="text" placeholder="Username" required>
    <input name="password" type="password" placeholder="Password" required>
    <button class="btn" type="submit">Login</button>
  </form>
  <p class="muted">Don't have an account? <a href="register.php">Register</a></p>
</div>
<?php include 'footer.php'; ?>