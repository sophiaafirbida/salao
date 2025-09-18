<?php
session_start();
require_once 'conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cliente_nome = $_POST['cliente_nome'];
    $servico = $_POST['servico'];
    $data = $_POST['data_reserva'];
    $hora = $_POST['hora_reserva'];

    $stmt = $conn->prepare("INSERT INTO reservas (cliente_nome, servico, data_reserva, hora_reserva) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $cliente_nome, $servico, $data, $hora);
    $stmt->execute();
}

header("Location: index.php");
exit();
?>