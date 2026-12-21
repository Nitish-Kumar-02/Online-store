<?php

error_reporting(E_ALL & ~E_DEPRECATED);
ini_set('display_errors', '0');

$host = getenv('DB_HOST') ?: 'localhost';
$port = getenv('DB_PORT') ?: '3306';
$dbname = getenv('DB_NAME') ?: 'shopdb';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';

$db_name = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

$options = [];
if ($host !== 'localhost') {
    $options[PDO::MYSQL_ATTR_SSL_CA] = '/etc/ssl/certs/ca-certificates.crt';
    $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
}

$conn = new PDO($db_name, $username, $password, $options);

?>
