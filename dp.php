<?php
$host = "localhost";
$user = "NP03CS4A240117";
$pass = "zOg1X24ldf";
$dbname = "NP03CS4A240117";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>