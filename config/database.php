<?php 
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'salary_db';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die(json_encode(['status' => 'error', 'message' => 'DB connection failed: '.$conn->connect_error]));
}

date_default_timezone_set('Asia/Colombo');
?>