<?php
// config/db.php
$DB_HOST = '127.0.0.1';
$DB_NAME = 'placito_db';
$DB_USER = 'root';
$DB_PASS = ''; // XAMPP default blank

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
    die("DB Connect failed: " . $mysqli->connect_error);
}
$mysqli->set_charset("utf8mb4");
