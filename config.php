<?php

$host = 'localhost';
$db  = 'concessionaria'; 
$user = 'root'; 
$pass = 'admin@123'; 
$charset = 'utf8mb4'; 


$conn = new mysqli($host, $user, $pass, $db); 

if ($conn->connect_errno) {

 die("A Conexão com o banco falhou: " . $conn->connect_error);
}
$conn->set_charset("utf8");
?>