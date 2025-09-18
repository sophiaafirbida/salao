<?php
session_start();
require_once 'conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm_password']);

    if ($password !== $confirm) {
        $error = "As senhas não coincidem.";
    } else {
        // Verifica se já existe usuário
        $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $check->bind_param("s", $username);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Este nome de usuário já existe.";
        } else {
            // Cadastra novo usuário
            $passwordHash = md5($password);
            $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->bind_param("ss", $username, $passwordHash);
            if ($stmt->execute()) {
                $_SESSION['user_id'] = $username;
                header("Location: index.php");
                exit();
            } else {
                $error = "Erro ao cadastrar.";
            }
        }
    }
}
?>

<h2>Cadastro de Usuário</h2>
<form method="POST">
    <input type="text" name="username" placeholder="Nome de usuário" required>
    <input type="password" name="password" placeholder="Senha" required>
    <input type="password" name="confirm_password" placeholder="Confirme a senha" required>
    <button type="submit">Cadastrar</button>
</form>

<?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<p>Já tem conta? <a href="login.php">Login</a></p>
