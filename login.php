<?php
session_start();
require_once 'conn.php';

$error = "";

// Verifica se foi enviado o formulário
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($action === 'login') {
        // LOGIN
        $passwordHash = md5($password);
        $sql = "SELECT * FROM users WHERE username = ? AND password = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $username, $passwordHash);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $_SESSION['user_id'] = $username;
            header("Location: index.php");
            exit();
        } else {
            $error = "Usuário ou senha incorretos.";
        }
    } elseif ($action === 'register') {
        // CADASTRO
        $confirm = trim($_POST['confirm_password']);

        if ($password !== $confirm) {
            $error = "As senhas não coincidem.";
        } else {
            $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
            $check->bind_param("s", $username);
            $check->execute();
            $check->store_result();

            if ($check->num_rows > 0) {
                $error = "Este nome de usuário já está em uso.";
            } else {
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
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login / Cadastro - Salão</title>
    <style>
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        padding: 0;
        height: 100vh;
        background: linear-gradient(135deg, #f8bbd0, #f48fb1);
        font-family: 'Segoe UI', sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        background-image: url(https://img.freepik.com/vetores-premium/tabuleiro-de-xadrez-rosa-pastel-xadrez-xadrez-xadrez-fundo-perfeito-para-papel-de-parede_565280-346.jpg);
    }

    .container {
        background: white;
        padding: 40px 30px;
        border-radius: 10px;
        width: 100%;
        max-width: 400px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.15);
    }

    h2 {
        text-align: center;
        color: #e964adff;
        margin-bottom: 25px;
    }

    form {
        display: none;
    }

    form.active {
        display: block;
    }

    input {
        width: 100%;
        padding: 12px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 15px;
    }

    button {
        width: 100%;
        background-color: #9c1d76ff;
        color: white;
        border: none;
        padding: 12px;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.3s;
    }

    button:hover {
        background-color: #ffffffff;
    }

    .toggle {
        text-align: center;
        margin-top: 15px;
    }

    .toggle a {
        color: #faed76ff;
        text-decoration: none;
        font-weight: bold;
    }

    .toggle a:hover {
        text-decoration: underline;
    }

    .error {
        color: red;
        text-align: center;
        margin-bottom: 10px;
    }
</style>
</head>
<body>

<div class="container">
    <h2 id="form-title">Login</h2>

    <?php if ($error): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <!-- Login Form -->
    <form method="POST" id="login-form" class="active">
        <input type="hidden" name="action" value="login">
        <input type="text" name="username" placeholder="Usuário" required>
        <input type="password" name="password" placeholder="Senha" required>
        <button type="submit">Entrar</button>
        <div class="toggle">
            <a href="#" onclick="toggleForm('register'); return false;">Criar nova conta</a>
        </div>
    </form>

    <!-- Register Form -->
    <form method="POST" id="register-form">
        <input type="hidden" name="action" value="register">
        <input type="text" name="username" placeholder="Novo usuário" required>
        <input type="password" name="password" placeholder="Senha" required>
        <input type="password" name="confirm_password" placeholder="Confirme a senha" required>
        <button type="submit">Cadastrar</button>
        <div class="toggle">
            <a href="#" onclick="toggleForm('login'); return false;">Já tenho uma conta</a>
        </div>
    </form>
</div>

<script>
    function toggleForm(type) {
        const loginForm = document.getElementById("login-form");
        const registerForm = document.getElementById("register-form");
        const title = document.getElementById("form-title");

        if (type === 'register') {
            loginForm.classList.remove("active");
            registerForm.classList.add("active");
            title.textContent = "Cadastro";
        } else {
            loginForm.classList.add("active");
            registerForm.classList.remove("active");
            title.textContent = "Login";
        }
    }
</script>

</body>
</html>
