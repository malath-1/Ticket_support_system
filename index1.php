<?php
require "config.php";

if (!isset($_SESSION['user'])) {
    header("Location: authlog.php");
} elseif ($_SESSION['user']['role'] === 'admin') {
    header("Location: Adashboard.php");
} else {
    header("Location: Udashboard.php");
}
exit();
