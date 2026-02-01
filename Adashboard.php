<?php
require "config.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: authlog.php");
    exit();
}

if (isset($_GET['close'])) {
    $stmt = $conn->prepare("UPDATE tickets SET status='Closed' WHERE id=?");
    $stmt->execute([$_GET['close']]);
    header("Location: Adashboard.php");
    exit();
}

$tickets = $conn->query("SELECT * FROM tickets ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>All Tickets</h2>
<a href="logout.php">Logout</a>

<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>User</th>
    <th>Status</th>
</tr>

<?php foreach ($tickets as $t): ?>
<tr>
    <td><?= $t['id'] ?></td>
    <td><?= htmlspecialchars($t['title']) ?></td>
    <td><?= $t['user_id'] ?></td>
    <td>
        <?= $t['status'] ?>
        <?php if ($t['status'] !== 'Closed'): ?>
            | <a href="?close=<?= $t['id'] ?>">Close</a>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>
</table>

</body>
</html>
