<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_uangkas";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["message" => "Connection Failed"]);
    exit;
}
 