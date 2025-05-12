<?php
$host = "localhost";   
$user = "root";         
$password = "";           
$database = "salon";     

// Create connection without closing it
$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Don't close the connection here!
?>