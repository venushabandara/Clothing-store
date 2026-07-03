<?php
require 'config.php';
session_destroy();
session_start();
$_SESSION['flash'] = 'Logged out.';
header('Location: index.php');
exit;
