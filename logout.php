<?php
session_start();
session_unset();
session_destroy();

// Redirect ke login.php
header("Location: login.php?pesan=logout");
exit();
?>
