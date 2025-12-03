<?php
session_start();
require_once "conexao.php"; 
require_once "../src/Usuario.php";

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    $usuario_id = $_POST['usuario_id'] ?? null;
    $senha_atual = $_POST['senha_atual'] ?? '';
    
    if ($usuario_id != $_SESSION['usuario_id'] || empty($senha_atual)) {
        $_SESSION['erro'] = "Erro de validação. Tente novamente.";
        header("Location: configuracoes.php?section=conta");
        exit;
    }

    try {
        $usuario = new Usuario($conexao);

        if ($usuario->verificarSenha($usuario_id, $senha_atual)) {
            
            if ($usuario->excluirConta($usuario_id)) {
                
                session_unset();
                session_destroy();
                
                header("Location: index.php"); 
                exit;
            } else {
                $_SESSION['erro'] = "Erro interno ao excluir a conta. Tente novamente mais tarde.";
            }

        } else {
            $_SESSION['erro'] = "Senha incorreta. A exclusão foi cancelada.";
        }

    } catch (Exception $e) {
        $_SESSION['erro'] = "Erro de sistema: " . $e->getMessage();
    }
    
    header("Location: configuracoes.php?section=conta");
    exit;
}

header("Location: configuracoes.php");
exit;
?>