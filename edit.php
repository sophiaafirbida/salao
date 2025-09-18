<?php
session_start();
require_once 'conn.php';

// Redireciona se o usuário não estiver logado
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
// Verifica se o ID foi passado
if (!isset($_GET['id'])) {
    echo "ID inválido.";
    exit();
}

$id = $_GET['id'];

// Busca a reserva
$stmt = $conn->prepare("SELECT * FROM reservas WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$reserva = $result->fetch_assoc();

if (!$reserva) {
    echo "Reserva não encontrada.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Reserva</title>
    <style>
        body {
            background: linear-gradient(135deg, #f8bbd0, #f48fb1);
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: white;
            padding: 35px;
            border-radius: 10px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #d81b60;
            margin-bottom: 25px;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        input {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 15px;
        }

        button {
            padding: 12px;
            background-color: #d81b60;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background-color: #c2185b;
        }

        .back-link {
            text-align: center;
            margin-top: 15px;
        }

        .back-link a {
            color: #d81b60;
            text-decoration: none;
            font-weight: bold;
        }

        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Editar Reserva</h2>
    <form action="update.php" method="POST">
        <input type="hidden" name="id" value="<?= $reserva['id'] ?>">
        <input type="text" name="cliente_nome" value="<?= htmlspecialchars($reserva['cliente_nome']) ?>" placeholder="Nome do Cliente" required>
        <input type="text" name="servico" value="<?= htmlspecialchars($reserva['servico']) ?>" placeholder="Serviço" required>
        <input type="date" name="data_reserva" value="<?= $reserva['data_reserva'] ?>" required>
        <input type="time" name="hora_reserva" value="<?= $reserva['hora_reserva'] ?>" required>
        <button type="submit">Salvar Alterações</button>
    </form>
    <div class="back-link">
        <a href="index.php">← Voltar para o painel</a>
    </div>
</div>

</body>
</html>
