<?php
require_once 'conf.php';
$directories = ["Forms", "Layouts", "Global"];

spl_autoload_register(function ($className) use ($directories) {
    foreach ($directories as $directory) {
        $filePath = __DIR__ . "/$directory/" . $className . '.php';
        if (file_exists($filePath)) {
            require_once $filePath;
            return;
        }
    }
});

$hello = new classes();
$db = new database($conf);
$mailer = new mailer($conf);
$form = new forms($conf);
$layout = new layouts();