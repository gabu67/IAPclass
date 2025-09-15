<?php
require_once 'Load.php';
$layout->header($conf);
print $hello->today();
$form->displayUserList();
echo "<br><a href='index.php'>Home</a> | <a href='signin.php'>Sign In</a>";
$layout->footer($conf);
?>