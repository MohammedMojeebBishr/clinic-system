<?php
require_once 'config/config.php';
require_once 'config/helpers.php';

if (isLoggedIn()) {
    redirect('dashboard.php');
} else {
    redirect('login.php');
}
?>
