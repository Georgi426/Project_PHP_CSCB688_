<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'gallery_db';
$port = 3310;


$conn = new mysqli($host, $user, $pass, $dbname, $port);

if ($conn->connect_error) {
    die("Връзката се провали: " . $conn->connect_error);
}
