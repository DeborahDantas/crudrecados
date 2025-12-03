<?php
session_start();
require_once "conexao.php"; 
require_once "../src/Usuario.php";

$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    $usuario = new Usuario($conexao);
    $resultado = $usuario->login($email, $senha);

    if ($resultado) {
        $user = $resultado;
        
        session_regenerate_id(true);

        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['usuario_nome'] = $user['nome'];
        $_SESSION['usuario_foto'] = $user['foto'] ?? null;
        $_SESSION['usuario_email'] = $user['email'];

        header("Location: index.php");
        exit;
    } else {
        $erro = "E-mail ou senha incorretos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Login</title>

<style>
    body {
        background: #1a1a1a; 
        background-image: url('assets/fundo_hex.jpeg'); 
        background-size: cover; 
        background-repeat: no-repeat;
        background-position: center center;
        background-attachment: fixed; 
        
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .container-auth { 
        max-width: 350px; 
        width: 90%;
        background: #222;
        padding: 35px;
        border-radius: 12px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.4); 
        color: white;
    }

    .container-auth h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #3fa9f5;
        text-shadow: none; 
    }

    .container-auth input {
        width: 100%;
        padding: 10px;
        margin: 6px 0 15px 0;
        border-radius: 6px;
        border: 1px solid #444; 
        background: #111;
        color: white;
        font-size: 15px;
        text-align: left; 
        
        box-shadow: none;
        transition: border-color 0.3s ease;
    }
    
    .container-auth input:focus {
        border-color: #3fa9f5;
        box-shadow: none;
        outline: none;
    }

    .container-auth button {
        width: 100%;
        background: #3fa9f5;
        color: black;
        border: none;
        padding: 12px;
        border-radius: 6px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        
        transition: background 0.3s ease; 
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3); 
    }

    .container-auth button:hover {
        background: #6ec4ff;
        box-shadow: 0 6px 10px rgba(0, 0, 0, 0.5); 
    }
    
    .container-auth button:active {
        transform: translateY(1px); 
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    }

    .erro-msg {
        text-align: center;
        color: #ff6b6b;
        font-weight: bold;
        margin-bottom: 15px;
    }
    
    .link-cadastro {
        text-align: center; 
        margin-top: 15px;
    }
    
    .link-cadastro a {
        color: #3fa9f5;
        font-weight: bold;
        text-decoration: none;
        
        transition: color 0.2s ease;
    }
    
    .link-cadastro a:hover {
        color: #6ec4ff;
        text-decoration: underline;
        text-shadow: none; 
    }
</style>

</head>
<body>

<div class="container-auth">
    <h2>Mural de Recados</h2>

    <?php if ($erro): ?>
        <div class="erro-msg"><?= $erro ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Seu email" required>
        <input type="password" name="senha" placeholder="Senha" required>

        <button type="submit">Entrar</button>

        <p class="link-cadastro">
            Não tem conta?
            <a href="cadastrar.php">Criar conta</a>
        </p>

    </form>
</div>

</body>
</html>