<?php
require_once 'config/config.php';
require_once 'config/helpers.php';

unset($_SESSION['user_id']);
unset($_SESSION['user_name']);
session_destroy();

redirect('login.php');
?>
