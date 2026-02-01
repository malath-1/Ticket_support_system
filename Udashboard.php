<?php
require "config.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'user') {
    header("Location: authlog.php");
    exit();
}

$id = $_SESSION['user']['id'];
$tickets = $conn->prepare("SELECT * FROM tickets WHERE user_id=?");
$tickets->execute([$id]);
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Tickets</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>My Tickets</h2>
<a href="create_ticket.php">Create Ticket</a> |
<a href="logout.php">Logout</a>

<?php foreach ($tickets as $t): ?>
<p>
    <?= htmlspecialchars($t['title']) ?> -
    <?= htmlspecialchars($t['status']) ?>
</p>
<?php endforeach; ?>

</body>
</html>
