<?php
require_once 'conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $cliente_nome = $_POST['cliente_nome'];
    $servico = $_POST['servico'];
    $data = $_POST['data_reserva'];
    $hora = $_POST['hora_reserva'];

    $stmt = $conn->prepare("UPDATE reservas SET cliente_nome=?, servico=?, data_reserva=?, hora_reserva=? WHERE id=?");
    $stmt->bind_param("ssssi", $cliente_nome, $servico, $data, $hora, $id);
    $stmt->execute();
}

header("Location: index.php");
exit();
?>