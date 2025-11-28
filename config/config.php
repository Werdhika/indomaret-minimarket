<?php 
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_indomaret";

$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>