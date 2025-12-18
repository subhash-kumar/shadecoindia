<?php

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || $_SERVER['SERVER_PORT'] == 443 ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? 'localhost';
$isLocal = in_array($host, ['localhost', '127.0.0.1', '::1']) || strpos($host, '.local') !== false;

$basePath = $isLocal 
    ? $protocol . 'localhost/shadco/' 
    : $protocol . 'https://shadecoindia.com/';

?>

