<?php

session_start();

session_unset();
session_destroy();

$projectBasePath = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/\\');
header('Location: ' . $projectBasePath . '/public/hub.php');
exit;

?>