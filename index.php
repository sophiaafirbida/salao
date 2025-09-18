<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once 'conn.php';

$result = $conn->query("SELECT * FROM reservas ORDER BY data_reserva, hora_reserva");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel de Reservas - Salão de Beleza</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #d81b60;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .container {
            max-width: 900px;
            margin: 30px auto;
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 12px rgba(0, 0, 0, 0.08);
        }

        h2 {
            margin-top: 0;
            text-align: center;
            color: #333;
        }

        form {
            margin-bottom: 30px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 10px;
        }

        input, button {
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        button {
            background-color: #d81b60;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background-color: #c2185b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #f1f1f1;
        }

        tr:nth-child(even) {
            background-color: #fafafa;
        }

        .actions a {
            margin-right: 10px;
            color: #d81b60;
            text-decoration: none;
            font-weight: bold;
        }

        .actions a:hover {
            text-decoration: underline;
        }

        .logout {
            text-align: right;
            margin-top: -20px;
            margin-bottom: 10px;
        }

        .logout a {
            color: #d81b60;
            text-decoration: none;
            font-weight: bold;
        }

        .logout a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<header>
    <h1>Salão de Beleza - Reservas</h1>
</header>

<div class="container">

    <div class="logout">
        <a href="logout.php">Sair</a>
    </div>

    <h2>Nova Reserva</h2>
    <form method="POST" action="save.php">
        <input type="text" name="cliente_nome" placeholder="Nome do Cliente" required>
        <input type="text" name="servico" placeholder="Serviço" required>
        <input type="date" name="data_reserva" required>
        <input type="time" name="hora_reserva" required>
        <button type="submit">Salvar</button>
    </form>

    <h2>Lista de Reservas</h2>
    <table>
        <tr>
            <th>Cliente</th>
            <th>Serviço</th>
            <th>Data</th>
            <th>Hora</th>
            <th>Ações</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['cliente_nome']) ?></td>
            <td><?= htmlspecialchars($row['servico']) ?></td>
            <td><?= htmlspecialchars($row['data_reserva']) ?></td>
            <td><?= htmlspecialchars($row['hora_reserva']) ?></td>
            <td class="actions">
                <a href="edit.php?id=<?= $row['id'] ?>">Editar</a>
                <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Tem certeza que deseja excluir esta reserva?')">Excluir</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
