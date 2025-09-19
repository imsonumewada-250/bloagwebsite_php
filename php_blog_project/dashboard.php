<?php
session_start();
if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}
require 'config.php';
$result = $conn->query("SELECT * FROM posts ORDER BY created_at DESC");
?>
<?php include 'header.php'; ?>
<div class="container">
    <h2>Dashboard</h2>
    <div class="navbar">
        <a href="create_post.php">Create New Post</a> | 
        <a href="logout.php">Logout</a>
    </div>

    <?php while($row = $result->fetch_assoc()): ?>
        <div class="post">
            <div class="post-title"><?= $row['title'] ?></div>
            <div class="post-meta"><?= $row['created_at'] ?></div>
            <div class="post-content"><?= $row['content'] ?></div>
            <a href="edit_post.php?id=<?= $row['id'] ?>">Edit</a> |
            <a href="delete_post.php?id=<?= $row['id'] ?>">Delete</a>
        </div>
    <?php endwhile; ?>
</div>
<?php include 'footer.php'; ?>
