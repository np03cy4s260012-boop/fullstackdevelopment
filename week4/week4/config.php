
<?php

if (PHP_SAPI === 'cli-server') {
    // Local Mac connection through SSH tunnel
    $host = '127.0.0.1;port=3307';
} else {
    // College server connection
    $host = 'localhost';
}

$db = 'np03cy4s260012';
$user = 'np03cy4s260012';
$pass = 'jwGZQ8rqBfZNGK';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
