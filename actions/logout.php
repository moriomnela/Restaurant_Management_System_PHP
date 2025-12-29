<?php
session_start();
session_unset();
session_destroy();
header("Location: ../login.php"); // Logout er por login page e chole jabe
exit;
?>
