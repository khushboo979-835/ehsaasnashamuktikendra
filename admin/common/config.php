<?php
$base_url = "https://ehsaasnashamuktikendra.com/";
$base_path = $_SERVER['DOCUMENT_ROOT'] . "/";

// Database Connection
$host = "localhost";
$user = "u467991428_ehsaasuser"; 
$pass = "1>lMPtyb"; 
$dbname = "u467991428_ehsaasdb"; 

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");
?>