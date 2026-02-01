<?php
require "config.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'user') {
    header("Location: authlog.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare(
        "INSERT INTO tickets (user_id, title, description, priority)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([
        $_SESSION['user']['id'],
        $_POST['title'],
        $_POST['description'],
        $_POST['priority']
    ]);

    header("Location: Udashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Ticket</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Create Ticket</h2>

<form method="POST">
    <input name="title" placeholder="Title" required>
    <textarea name="description" placeholder="Description" required></textarea>
    <select name="priority">
        <option>Low</option>
        <option>Medium</option>
        <option>High</option>
    </select>
    <button>Create</button>
</form>

<a href="Udashboard.php">Back</a>
</body>
</html>
