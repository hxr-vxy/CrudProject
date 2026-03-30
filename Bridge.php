<?php 

$conn = new mysqli("localhost", "root", "", "School_Db");

if($conn->connect_error) {
    die("Connection Error: " .$connect_error);
}

?>