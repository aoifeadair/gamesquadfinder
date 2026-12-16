<?php
// SquadFinder database connection. Update these values if your WAMP setup differs.
$servername = 'localhost';
$username = 'root';
$password = ''; // Set your MySQL password here if you have one.
$dbname = 'gaming_squad_finder';

mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    error_log('SquadFinder database connection failed: ' . $conn->connect_error);
    http_response_code(500);
    exit('Database connection unavailable. Import setup.sql in phpMyAdmin and check db_connect.php.');
}
$conn->set_charset('utf8mb4');
