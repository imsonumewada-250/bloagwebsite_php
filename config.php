<?php
// Update these values for your local environment (XAMPP/MAMP)
$host = "sql311.infinityfree.com";
$user = "if0_39928340";
$pass = "7MUuFQpPyOP";
$dbname = "if0_39928340_blog_db";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
function e($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>