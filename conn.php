<?php
$host = 'localhost';
$user = 'root';
$pass = 'root'; // senha do MySQL (ex: 'root' no Laragon)
$db = 'salaotrabalho';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>
