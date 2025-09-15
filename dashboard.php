<?php
session_start();
require_once 'Load.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: signin.php');
    exit;
}

$layout->header($conf);
echo "<h2>Welcome, " . htmlspecialchars($_SESSION['username']) . "!</h2>";
$form->displayUserList();
echo "<br><a href='logout.php'>Logout</a> | <a href='index.php'>Home</a>";
$layout->footer($conf);
?>