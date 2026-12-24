<?php
session_start();

// empty the session, remove the session cookie, then destroy the session
$_SESSION = array();
setcookie(session_name(), "", time() - 3600, "/");
session_destroy();

header("Location: ../commonui/view/login.php");
exit;
?>
