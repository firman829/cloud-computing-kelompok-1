<?php
session_start();
session_destroy();
setcookie('loggedin', '', time() - 3600, '/');
setcookie('role', '', time() - 3600, '/');
setcookie('user_id', '', time() - 3600, '/');
header('Location: index.php');
exit;
