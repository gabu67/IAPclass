<?php
require_once 'Load.php';
$layout->header($conf);
print $hello->today();
$form->login();
$layout->footer($conf);