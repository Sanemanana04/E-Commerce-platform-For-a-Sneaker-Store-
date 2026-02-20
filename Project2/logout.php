<?php
// logout script
session_start();
unset($_SESSION['email']);
session_destroy();
header('Location: login.php');

?>