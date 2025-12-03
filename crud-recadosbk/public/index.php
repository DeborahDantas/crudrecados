<?php
session_start();
require_once "../src/Usuario.php";

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$nome_usuario = $_SESSION['usuario_nome'] ?? 'Usuário';
$foto_usuario = $_SESSION['usuario_foto'] ?? null;

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Mural de Recados</title>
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
    
    .sidebar-menu a:hover {
        background: #3fa9f5;
        color: black;
        font-weight: bold;
    }
    
    .content-area {
        flex-grow: 1;
        padding: 20px;
        overflow-y: auto;
    }
    
    .mural-container {
        max-width: 700px;
        margin: 0 auto;
    }
    
    .mural-container h1 {
        color: #3fa9f5;
        text-align: center;
        margin-bottom: 30px;
    }
    
    .post-form-card, .recado-card {
        background: #222;
        padding: 25px;
        border-radius: 8px;
        margin-bottom: 30px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
    }

    .post-form-card textarea {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 6px;
        border: 1px solid #444;
        background: #111;
        color: white;
        resize: vertical;
        min-height: 100px;
        box-sizing: border-box; 
    }

    .post-form-card button {
        background: #3fa9f5;
        color: black;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
        float: right; 
    }

    .post-form-card button:hover {
        background: #6ec4ff;
    }

    .recado-card {
        padding: 15px;
        border-left: 5px solid #3fa9f5;
        margin-bottom: 15px;
        box-shadow: 0 0 8px rgba(0, 0, 0, 0.3);
    }
    
    .recado-header {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
        border-bottom: 1px dashed #333;
        padding-bottom: 8px;
    }
    
    .recado-header img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        margin-right: 10px;
        border: 2px solid #3fa9f5;
    }
    
    .recado-info strong {
        color: #6ec4ff;
        font-weight: bold;
    }
    
    .recado-info small {
        display: block;
        color: #aaa;
        font-size: 12px;
    }
    
    .recado-body p {
        margin: 0;
        line-height: 1.5;
    }

    .recado-actions {
        margin-left: auto;
    }
    
    .recado-actions a {
        color: #ff6b6b;
        text-decoration: none;
        margin-left: 10px;
        transition: color 0.2s;
    }
    .recado-actions a:hover {
        color: #ff9b9b;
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
            <a href="configuracoes.php">Configurações</a>
            <a href="perfil.php">Perfil</a>
            <a href="logout.php" style="color:#ff6b6b;">Sair (Logout)</a>
        </div>
    </div>

    <div class="content-area">
        <div class="mural-container">
            <h1>Mural de Recados</h1>

            <div class="post-form-card">
                <form method="POST" action="criar_recado.php">
                    <textarea name="conteudo" placeholder="Escreva seu recado aqui..." required></textarea>
                    <button type="submit">Publicar</button>
                    <div style="clear:both;"></div> 
                </form>
            </div>

            <div class="recado-card">
                <div class="recado-header">
                    <img src="<?= $fotoPath ?>" alt="Foto de Perfil">
                    <div class="recado-info">
                        <strong><?= $nome_usuario ?></strong>
                        <small>Publicado em 02/12/2025 às 09:30</small>
                    </div>
                    <div class="recado-actions">
                        <a href="editar.php?id=1">Editar</a>
                        <a href="excluir.php?id=1">Excluir</a>
                    </div>
                </div>
                <div class="recado-body">
                    <p>
                        Olá! O novo menu lateral ficou ótimo e ajuda a organizar as opções!
                    </p>
                </div>
            </div>
            
        </div>
    </div>
    
</body>
</html>