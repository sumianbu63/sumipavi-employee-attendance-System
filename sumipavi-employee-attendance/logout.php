<?php
session_start();
unset($_SESSION['sumipavi_admin']);
session_destroy();
header('Location: login.php');
exit;
