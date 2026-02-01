<?php
session_start();
session_destroy();
header("Location: authlog.php");
exit();
