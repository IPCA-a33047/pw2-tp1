<?php
session_start();
require_once 'config.php';

$mensagem = "";
$tipo_msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['registar'])) {
    $nome  = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];
    $tipo  = $_POST['tipo']; // aluno, funcionario ou gestor

    // 1. Criptografar a password (Requisito RF1.3 - Hash Seguro)
    $pass_hash = password_hash($pass, PASSWORD_DEFAULT);

    // 2. Verificar se o email já existe
    $check = $conn->prepare("SELECT id FROM utilizadores WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $mensagem = "Erro: Este e-mail já está registado!";
        $tipo_msg = "error";
    } else {
        // 3. Inserir novo utilizador
        $stmt = $conn->prepare("INSERT INTO utilizadores (nome, email, password, tipo) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nome, $email, $pass_hash, $tipo);
        
        if ($stmt->execute()) {
            $mensagem = "Conta criada com sucesso! Já pode fazer login.";
            $tipo_msg = "success";
        } else {
            $mensagem = "Erro ao criar conta.";
            $tipo_msg = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Criar Conta - IPCA</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        h2 { color: #1a73e8; text-align: center; margin-bottom: 25px; }
        input, select { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .btn { background: #1a73e8; color: white; border: none; padding: 12px; width: 100%; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 1rem; }
        .alert { padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center; font-size: 0.9rem; }
        .success { background: #e6f4ea; color: #1e8e3e; }
        .error { background: #fce8e6; color: #d93025; }
        .footer-link { text-align: center; margin-top: 20px; font-size: 0.9rem; }
    </style>
</head>
<body>

<div class="card">
    <h2>Registo Académico</h2>

    <?php if($mensagem): ?>
        <div class="alert <?= $tipo_msg ?>"><?= $mensagem ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="nome" placeholder="Nome Completo" required>
        <input type="email" name="email" placeholder="E-mail Institucional" required>
        <input type="password" name="password" placeholder="Defina uma Password" required>
        
        <label style="font-size: 0.8rem; color: #666;">Tipo de Perfil:</label>
        <select name="tipo">
            <option value="aluno">Aluno</option>
            <option value="funcionario">Funcionário (Serviços)</option>
            <option value="gestor">Gestor Pedagógico</option>
        </select>

        <button type="submit" name="registar" class="btn">Criar Minha Conta</button>
    </form>

    <div class="footer-link">
        Já tem conta? <a href="login.php" style="color: #1a73e8; text-decoration: none;">Faça Login aqui</a>
    </div>
</div>

</body>
</html>