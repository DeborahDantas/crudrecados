<?php
session_start();
require_once "conexao.php";
require_once "../src/Usuario.php";

/*
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}
*/

$nome_usuario = $_SESSION['usuario_nome'] ?? 'Usuário Teste';
$foto_usuario = $_SESSION['usuario_foto'] ?? null;

// Parâmetro para controlar qual seção está ativa (padrão: notificacoes)
$active_section = $_GET['section'] ?? 'notificacoes'; 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Configurações da Conta</title>
</head>

<style>
    body {
        margin: 0;
        padding: 0;
        background: #1a1a1a; 
        background-image: url('fundo_hex.jpeg'); 
        background-size: cover; 
        background-repeat: no-repeat;
        background-attachment: fixed; 
        font-family: Arial, sans-serif;
        color: white;
        display: flex;
        min-height: 100vh;
    }
    
    .sidebar {
        width: 250px;
        background: #111;
        box-shadow: 2px 0 5px rgba(0, 0, 0, 0.5);
        padding: 20px 0;
        flex-shrink: 0;
    }
    
    .sidebar-header {
        text-align: center;
        padding: 10px 20px 30px;
        border-bottom: 1px solid #333;
        margin-bottom: 15px;
    }

    .sidebar-header h2 {
        color: #3fa9f5;
        margin: 5px 0 0;
        font-size: 1.5em;
    }
    
    .sidebar-profile-img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 10px;
        border: 3px solid #3fa9f5;
    }
    
    .sidebar-menu a {
        display: block;
        color: #ddd;
        padding: 12px 20px;
        text-decoration: none;
        transition: background 0.2s, color 0.2s;
    }
    
    .sidebar-menu a:hover, .sidebar-menu a.active {
        background: #3fa9f5; 
        color: black;
        font-weight: bold;
    }
    
    .content-area {
        flex-grow: 1;
        padding: 40px 20px;
        overflow-y: auto;
    }
    
    .settings-layout {
        max-width: 950px; 
        margin: 0 auto;
        display: flex; 
        background: #222;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
        min-height: 700px; 
    }
    
    .settings-menu {
        width: 250px;
        border-right: 1px solid #333;
        padding: 20px 0;
        flex-shrink: 0;
    }

    .settings-menu h2 {
        padding: 0 20px;
        color: #6ec4ff;
        font-size: 1.1em;
        margin-bottom: 15px;
    }
    
    .settings-menu a {
        display: block;
        padding: 12px 20px;
        text-decoration: none;
        color: #ddd;
        transition: background 0.2s, border-left 0.2s;
        border-left: 5px solid transparent;
        margin-left: -1px; 
    }
    
    .settings-menu a:hover {
        background: #2a2a2a;
    }
    
    .settings-menu a.active-section {
        background: #1a1a1a; 
        border-left: 5px solid #3fa9f5; 
        color: white;
        font-weight: bold;
    }

    .settings-content {
        flex-grow: 1;
        padding: 30px;
    }
    
    .settings-content h1 {
        color: #3fa9f5;
        margin-top: 0;
        border-bottom: 1px solid #333;
        padding-bottom: 15px;
        margin-bottom: 25px;
        font-size: 2em;
    }

    .form-group {
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 1px dashed #333;
    }
    
    .form-group:last-child {
        border-bottom: none;
    }

    .form-group h3 {
        color: #ddd;
        margin-top: 0;
        font-size: 1.2em;
    }
    
    .form-group p {
        color: #aaa;
        font-size: 0.95em;
        margin-top: 5px;
        margin-bottom: 10px;
    }

    .toggle-switch-area {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    
    .switch {
      position: relative;
      display: inline-block;
      width: 40px;
      height: 24px;
    }
    
    .switch input {opacity: 0; width: 0; height: 0;}
    
    .slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #ccc;
      transition: .4s;
      border-radius: 24px;
    }
    
    .slider:before {
      position: absolute;
      content: "";
      height: 16px;
      width: 16px;
      left: 4px;
      bottom: 4px;
      background-color: white;
      transition: .4s;
      border-radius: 50%;
    }
    
    input:checked + .slider {
      background-color: #3fa9f5;
    }
    
    input:checked + .slider:before {
      transform: translateX(16px);
    }
    
    .btn-danger {
        background: #ff4d4d;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }
    .btn-danger:hover {
        background: #ff6b6b;
    }

</style>


<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <?php 
            $fotoPath = $foto_usuario ? '../uploads/' . $foto_usuario : 'assets/default_profile.png';
            ?>
            <img src="<?= $fotoPath ?>" alt="Perfil" class="sidebar-profile-img">
            <h2><?= $nome_usuario ?></h2>
        </div>
        

<div class="sidebar-menu">
    <a href="index.php">Mural Principal</a>
    <a href="minhas_postagens.php">Minhas Postagens</a>
    <a href="configuracoes.php" class="active">Configurações</a> <a href="perfil.php">Perfil</a>
    <a href="logout.php" style="color:#ff6b6b;">Sair (Logout)</a>
</div>

    </div>

    <div class="content-area">
        
        <div class="settings-layout">
            
            <div class="settings-menu">
                <h2>GERENCIAMENTO</h2>
                <a href="?section=notificacoes" class="<?= $active_section == 'notificacoes' ? 'active-section' : '' ?>">Notificações</a>
                <a href="?section=privacidade" class="<?= $active_section == 'privacidade' ? 'active-section' : '' ?>">Privacidade do Perfil</a>
                <a href="?section=conta" class="<?= $active_section == 'conta' ? 'active-section' : '' ?>" style="color:#ff6b6b;">Excluir Conta</a>
            </div>

            <div class="settings-content">

                <?php if ($active_section == 'notificacoes'): ?>
                    <h1>Notificações</h1>
                    
                    <div class="form-group">
                        <div class="toggle-switch-area">
                            <div>
                                <h3>Notificações por E-mail</h3>
                                <p>Receba um e-mail quando alguém responder ao seu recado.</p>
                            </div>
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="toggle-switch-area">
                            <div>
                                <h3>Notificações do Sistema</h3>
                                <p>Mostrar avisos no mural sobre novas funcionalidades.</p>
                            </div>
                            <label class="switch">
                                <input type="checkbox">
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>
                
                <?php elseif ($active_section == 'privacidade'): ?>
                    <h1>Privacidade do Perfil</h1>
                    
                    <div class="form-group">
                        <div class="toggle-switch-area">
                            <div>
                                <h3>Mostrar E-mail Apenas para Administradores</h3>
                                <p>Oculta seu endereço de e-mail dos outros usuários do mural.</p>
                            </div>
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <h3>Status Online</h3>
                        <p>Permitir que outros usuários vejam quando você está ativo.</p>
                        <label class="switch">
                            <input type="checkbox">
                            <span class="slider"></span>
                        </label>
                    </div>

                <?php elseif ($active_section == 'conta'): ?>
                    <h1>Excluir Conta</h1>
                    
                    <div class="form-group">
                        <h3>Atenção: Ação Irreversível</h3>
                        <p style="color: #ff6b6b; font-weight: bold;">
                            Excluir sua conta removerá permanentemente todos os seus recados,
                            dados de perfil e sua foto. Esta ação não pode ser desfeita.
                        </p>
                        <p>Para confirmar, digite sua senha:</p>
                        <input type="password" placeholder="Sua Senha" style="width: 300px; margin-bottom: 15px;">
                        
                        <form method="POST" action="excluir_conta_permanente.php" onsubmit="return confirm('Tem certeza absoluta que deseja excluir sua conta? TODOS os dados serão perdidos.');">
                            <button type="submit" class="btn-danger">Excluir Minha Conta Permanentemente</button>
                        </form>
                    </div>
                    
                <?php endif; ?>

            </div> </div> </div> </body>
</html>