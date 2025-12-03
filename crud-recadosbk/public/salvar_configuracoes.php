<?php
session_start();

require_once "conexao.php"; 
require_once "../src/Usuario.php";

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    $acao = $_POST['acao'] ?? '';
    $usuario_id = $_SESSION['usuario_id'];


    try {
        $usuario = new Usuario($conexao); 
    } catch (Exception $e) {
        $_SESSION['erro'] = "Erro de sistema: Não foi possível carregar a lógica do usuário.";
        header("Location: configuracoes.php");
        exit;
    }

    if ($acao === 'notificacoes') {
        
        $notif_email = isset($_POST['notif_email']) ? 1 : 0;
        $notif_sistema = isset($_POST['notif_sistema']) ? 1 : 0;
        
        if ($usuario->atualizarNotificacoes($usuario_id, $notif_email, $notif_sistema)) {
            $_SESSION['sucesso'] = "Configurações de Notificações salvas com sucesso!";
            header("Location: configuracoes.php?section=notificacoes");
            exit;
        } else {
            $_SESSION['erro'] = "Erro ao salvar Notificações. Verifique a classe Usuario.";
            header("Location: configuracoes.php?section=notificacoes");
            exit;
        }
    } 

    elseif ($acao === 'privacidade') {
        
        $priv_email = isset($_POST['priv_email']) ? 1 : 0;
        $priv_online = isset($_POST['priv_online']) ? 1 : 0;

        if ($usuario->atualizarPrivacidade($usuario_id, $priv_email, $priv_online)) {
            $_SESSION['sucesso'] = "Configurações de Privacidade salvas com sucesso!";
            header("Location: configuracoes.php?section=privacidade");
            exit;
        } else {
            $_SESSION['erro'] = "Erro ao salvar Privacidade. Verifique a classe Usuario.";
            header("Location: configuracoes.php?section=privacidade");
            exit;
        }
    }
} 

header("Location: configuracoes.php");
exit;
?>