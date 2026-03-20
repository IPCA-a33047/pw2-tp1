<?php
session_start();
require_once 'config.php';

// Se já houver uma sessão ativa, manda logo para o index
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$erro = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Procurar o utilizador pelo email
    $stmt = $conn->prepare("SELECT id, nome, password, tipo FROM utilizadores WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        // Verificar a password com o hash do banco de dados (RF1.3)
        if (password_verify($password, $user['password'])) {
            
            // Limpeza de segurança antes de iniciar nova sessão
            session_unset();
            session_regenerate_id(true);

            // Guardar dados cruciais na sessão
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nome'] = $user['nome'];
            $_SESSION['user_tipo'] = strtolower($user['tipo']);

            header("Location: index.php");
            exit();
        } else {
            $erro = "Password incorreta!";
        }
    } else {
        $erro = "Utilizador não encontrado!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Login - IPCA Académico</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 380px; text-align: center; }
        h2 { color: #1a73e8; margin-bottom: 25px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .btn { background: #1a73e8; color: white; border: none; padding: 12px; width: 100%; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 1rem; margin-top: 10px; }
        .btn:hover { background: #1765cc; }
        .error { color: #d93025; background: #fce8e6; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 0.9rem; }
        .footer { margin-top: 25px; font-size: 0.9rem; color: #5f6368; }
        .footer a { color: #1a73e8; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>

<div class="login-card">
    <h2>IPCA Login</h2>

    <?php if($erro): ?>
        <div class="error"><?= $erro ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="E-mail" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login" class="btn">Entrar</button>
    </form>

    <div class="footer">
        Ainda não tem conta? <br>
        <a href="registo.php">Criar novo utilizador</a>
    </div>
</div>

</body>
</html>