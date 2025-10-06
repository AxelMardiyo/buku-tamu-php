<?php
session_start();
session_destroy();
// Redirect ke login dengan status logout
header("Location: login.php?logout=sukses");
exit;
