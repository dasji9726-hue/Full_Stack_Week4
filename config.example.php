<?php
// Set these environment variables on the server, or copy this file to config.php
// and supply the database settings privately.
$host = getenv('COURSE_DB_HOST') !== false ? getenv('COURSE_DB_HOST') : 'localhost';
$port = getenv('COURSE_DB_PORT') !== false ? (int)getenv('COURSE_DB_PORT') : 3306;
$db = getenv('COURSE_DB_NAME') !== false ? getenv('COURSE_DB_NAME') : 'np02cs4a250161';
$user = getenv('COURSE_DB_USER');
$pass = getenv('COURSE_DB_PASSWORD');
if ($user === false || $pass === false) {
    throw new RuntimeException('Database credentials have not been configured.');
}
$charset = 'utf8mb4';
$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";