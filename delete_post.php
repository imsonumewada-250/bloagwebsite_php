<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
require 'config.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare('DELETE FROM posts WHERE id=? AND user_id=?');
$stmt->bind_param('ii',$id,$_SESSION['user_id']);
$stmt->execute();
header('Location: view_posts.php'); exit;