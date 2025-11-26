<?php

$servername = "localhost";
$username = "root";      
$password = "";          
$database = "skin_glow"; 
$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>