<?php
session_start();
require_once "../src/Usuario.php";

/*
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}
*/

$nome_usuario = $_SESSION['usuario_nome'] ?? 'Usuário Teste';
$email_usuario = $_SESSION['usuario_email'] ?? 'teste@mural.com';
$foto_usuario = $_SESSION['usuario_foto'] ?? null;

$active_tab = $_GET['tab'] ?? 'info'; 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Perfil de <?= $nome_usuario ?></title>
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
    
    .profile-card {
        max-width: 900px;
        margin: 0 auto;
        background: #222;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
    }
    
    .profile-card h1 {
        color: #3fa9f5;
        margin-top: 0;
        border-bottom: 1px solid #333;
        padding-bottom: 15px;
        margin-bottom: 20px;
    }

    .tabs-menu {
        display: flex;
        border-bottom: 2px solid #3fa9f5;
        margin-bottom: 20px;
    }
    
    .tabs-menu a {
        padding: 10px 15px;
        text-decoration: none;
        color: #ddd;
        font-weight: bold;
        transition: color 0.2s, background 0.2s;
        border-bottom: 2px solid transparent;
        margin-bottom: -2px;
    }

    .tabs-menu a:hover {
        color: #6ec4ff;
    }

    .tabs-menu a.active-tab {
        color: #3fa9f5;
        border-bottom: 2px solid #3fa9f5;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 5px;
        color: #aaa;
        font-weight: bold;
    }
    
    .form-group input[type="text"],
    .form-group input[type="email"],
    .form-group input[type="password"] {
        width: 100%;
        padding: 10px;
        border-radius: 6px;
        border: 1px solid #444;
        background: #111;
        color: white;
        box-sizing: border-box;
    }

    .form-group button {
        background: #3fa9f5;
        color: black;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    .form-group button:hover {
        background: #6ec4ff;
    }

    .profile-photo-area {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
    }
    
    .profile-photo-area img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        margin-right: 20px;
        border: 4px solid #3fa9f5;
    }
    
    .custom-file-upload {
        display: inline-block;
        background: #444;
        color: white;
        padding: 8px 15px;
        border-radius: 6px;
        cursor: pointer;
        transition: background 0.3s;
        border: 1px solid #333;
    }
    .custom-file-upload:hover {
        background: #555;
    }
    #foto-upload {
        display: none;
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
            <a href="perfil.php" class="active">Perfil</a> <a href="logout.php" style="color:#ff6b6b;">Sair (Logout)</a>
        </div>
    </div>

    <div class="content-area">
        <div class="profile-card">
            <h1>Configurações de Perfil</h1>
            
            <div class="tabs-menu">
                <a href="?tab=info" class="<?= $active_tab == 'info' ? 'active-tab' : '' ?>">Visão Geral</a>
                <a href="?tab=edit" class="<?= $active_tab == 'edit' ? 'active-tab' : '' ?>">Editar Dados</a>
                <a href="?tab=password" class="<?= $active_tab == 'password' ? 'active-tab' : '' ?>">Alterar Senha</a>
                <a href="?tab=photo" class="<?= $active_tab == 'photo' ? 'active-tab' : '' ?>">Foto de Perfil</a>
            </div>
            
            <div class="tab-content">

                <?php if ($active_tab == 'info'): ?>
                    <h2>Informações Básicas</h2>
                    <div class="form-group">
                        <label>Nome Completo:</label>
                        <p style="font-size: 1.1em; color: #ddd;"><?= $nome_usuario ?></p>
                    </div>
                    <div class="form-group">
                        <label>Email de Acesso:</label>
                        <p style="font-size: 1.1em; color: #ddd;"><?= $email_usuario ?></p>
                    </div>
                    <?php elseif ($active_tab == 'edit'): ?>
                    <h2>Editar Nome e Email</h2>
                    <form method="POST" action="atualizar_perfil.php">
                        <div class="form-group">
                            <label for="nome">Nome:</label>
                            <input type="text" id="nome" name="nome" value="<?= $nome_usuario ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email">E-mail:</label>
                            <input type="email" id="email" name="email" value="<?= $email_usuario ?>" required>
                        </div>
                        <div class="form-group">
                            <button type="submit">Salvar Alterações</button>
                        </div>
                    </form>

                <?php elseif ($active_tab == 'password'): ?>
                    <h2>Alterar Senha</h2>
                    <form method="POST" action="atualizar_senha.php">
                        <div class="form-group">
                            <label for="current_password">Senha Atual:</label>
                            <input type="password" id="current_password" name="current_password" required>
                        </div>
                        <div class="form-group">
                            <label for="new_password">Nova Senha:</label>
                            <input type="password" id="new_password" name="new_password" required>
                        </div>
                        <div class="form-group">
                            <label for="confirm_password">Confirmar Nova Senha:</label>
                            <input type="password" id="confirm_password" name="confirm_password" required>
                        </div>
                        <div class="form-group">
                            <button type="submit">Alterar Senha</button>
                        </div>
                    </form>

                <?php elseif ($active_tab == 'photo'): ?>
                    <h2>Gerenciar Foto de Perfil</h2>
                    <form method="POST" action="upload_foto.php" enctype="multipart/form-data">
                        <div class="profile-photo-area">
                            <img src="<?= $fotoPath ?>" alt="Foto Atual" id="currentPhoto">
                            <div>
                                <label for="foto-upload" class="custom-file-upload">Escolher Nova Foto</label>
                                <input type="file" id="foto-upload" name="foto" accept="image/*" required>
                                <p style="color: #aaa; font-size: 0.9em; margin-top: 10px;">
                                    Formatos aceitos: JPG, PNG. Tamanho máximo: 5MB.
                                </p>
                            </div>
                        </div>
                        <button type="submit">Fazer Upload da Foto</button>
                    </form>

                <?php endif; ?>

            </div> </div> </div> <script>
        document.getElementById('foto-upload').addEventListener('change', function(event) {
            if (event.target.files.length > 0) {
                const src = URL.createObjectURL(event.target.files[0]);
                document.getElementById('currentPhoto').src = src;
            }
        });
    </script>
</body>
</html>