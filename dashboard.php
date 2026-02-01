<?php
require "../config.php";

$id = $_SESSION['user']['id'];
$tickets = $conn->prepare("SELECT * FROM tickets WHERE user_id=?");
$tickets->execute([$id]);
?>

<h2>My Tickets</h2>
<a href="create_ticket.php">Create Ticket</a>

<?php foreach ($tickets as $t): ?>
<p>
 <a href="ticket.php?id=<?= $t['id'] ?>">
  <?= $t['title'] ?> (<?= $t['status'] ?>)
 </a>
</p>
<?php endforeach; ?>
