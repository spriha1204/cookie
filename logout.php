<?php
session_start();
// Remove session and cookie
session_unset();
session_destroy();
if (isset($_COOKIE['rememberme'])) {
    setcookie('rememberme', '', time() - 3600, '/');
}
header('Location: login.php');
exit();
