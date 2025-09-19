<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
require 'config.php';
$stmt = $conn->prepare('SELECT p.id,p.title,p.content,p.created_at,p.user_id,u.username FROM posts p JOIN users u ON p.user_id=u.id ORDER BY p.created_at DESC');
$stmt->execute();
$result = $stmt->get_result();
include 'header.php';
?>
<div class="card">
  <div class="card-header">
    <h2>Dashboard</h2>
    <div class="actions">
      <a class="btn small" href="create_post.php">Create New Post</a>
      <a class="btn small ghost" href="logout.php">Logout</a>
    </div>
  </div>
  <?php if($result->num_rows>0): ?>
    <?php while($row=$result->fetch_assoc()): ?>
      <article class="post">
        <h3 class="post-title"><?= e($row['title']) ?></h3>
        <div class="post-meta">By <?= e($row['username']) ?> • <?= e($row['created_at']) ?></div>
        <div class="post-body"><?= nl2br(e($row['content'])) ?></div>
        <?php if($row['user_id']===$_SESSION['user_id']): ?>
          <div class="post-actions">
            <a href="edit_post.php?id=<?= $row['id'] ?>" class="link">Edit</a>
            <a href="delete_post.php?id=<?= $row['id'] ?>" class="link" onclick="return confirm('Delete this post?')">Delete</a>
          </div>
        <?php endif; ?>
      </article>
    <?php endwhile; ?>
  <?php else: ?>
    <p class="muted">No posts yet. <a href="create_post.php">Create one</a>.</p>
  <?php endif; ?>
</div>
<?php include 'footer.php'; ?>