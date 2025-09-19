<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
require 'config.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    if ($title===''||$content==='') $error='Title and content required.';
    else {
        $stmt = $conn->prepare('INSERT INTO posts (title,content,user_id) VALUES (?,?,?)');
        $stmt->bind_param('ssi',$title,$content,$_SESSION['user_id']);
        if ($stmt->execute()) { header('Location: view_posts.php'); exit; }
        else $error='Error: '.$conn->error;
    }
}
include 'header.php';
?>
<div class="form-card">
  <h2>Create Post</h2>
  <?php if(!empty($error)): ?><p class="msg error"><?= e($error) ?></p><?php endif; ?>
  <form method="post" class="form">
    <input name="title" type="text" placeholder="Title" required>
    <textarea name="content" rows="8" placeholder="Write your post..." required></textarea>
    <button class="btn" type="submit">Publish</button>
  </form>
</div>
<?php include 'footer.php'; ?>