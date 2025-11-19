<?php
session_start();
include 'db.php';
if (!isset($_SESSION['admin'])) {
    header("Location: admin-login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $body = $_POST['content'];

    $stmt = $mysqli->prepare("INSERT INTO announcements (title, content) VALUES (?, ?)");
    $stmt->bind_param("ss", $title, $body);
    $stmt->execute();
}
?>
<!DOCTYPE html>
<html>
<head><title>Admin Dashboard</title></head>
<body>
<h2>Welcome, Admin</h2>
<form method="post">
    <input type="text" name="title" placeholder="Announcement Title" required><br><br>
    <textarea name="content" placeholder="Write announcement..." required></textarea><br><br>
    <button type="submit">Publish</button>
</form>
<a href="admin-logout.php">Logout</a>
</body>
</html>
