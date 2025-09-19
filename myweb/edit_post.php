<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
require 'config.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare('SELECT id,title,content,user_id FROM posts WHERE id=? LIMIT 1');
$stmt->bind_param('i',$id); $stmt->execute(); $post = $stmt->get_result()->fetch_assoc();
if (!$post) die('Post not found.');
if ($post['user_id'] !== $_SESSION['user_id']) die('Permission denied.');
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $title = trim($_POST['title']); $content = trim($_POST['content']);
    if ($title===''||$content==='') $error='Title and content required.';
    else {
        $stmt = $conn->prepare('UPDATE posts SET title=?,content=? WHERE id=? AND user_id=?');
        $stmt->bind_param('ssii',$title,$content,$id,$_SESSION['user_id']);
        if ($stmt->execute()) { header('Location: view_posts.php'); exit; }
        else $error='Error: '.$conn->error;
    }
}
include 'header.php';
?>
<div class="form-card">
  <h2>Edit Post</h2>
  <?php if(!empty($error)): ?><p class="msg error"><?= e($error) ?></p><?php endif; ?>
  <form method="post" class="form">
    <input name="title" type="text" value="<?= e($post['title']) ?>" required>
    <textarea name="content" rows="8" required><?= e($post['content']) ?></textarea>
    <button class="btn" type="submit">Update</button>
  </form>
</div>
<?php include 'footer.php'; ?>