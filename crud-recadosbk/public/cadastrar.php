<?php
// Arquivo: public/cadastrar.php
require_once "../src/Usuario.php";
session_start();
// 1. INCLUSÃO DA CONEXÃO
require_once "conexao.php"; // Certifique-se que este arquivo existe e define $conexao

if ($_POST) {
    // 2. PASSANDO A CONEXÃO PARA O CONSTRUTOR
    $user = new Usuario($conexao);

    $existe = $user->buscarPorEmail($_POST['email']);
    if ($existe) {
        $erro = "Este e-mail já está cadastrado!";
    } else {

        $fotoNome = null;

        if (!empty($_FILES['foto']['name'])) {

            $pasta = "../uploads/";

            if (!is_dir($pasta)) {
                mkdir($pasta, 0777, true);
            }

            $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $fotoNome = uniqid() . "." . $ext;

            move_uploaded_file($_FILES['foto']['tmp_name'], $pasta . $fotoNome);
        }

        $user->criar($_POST['nome'], $_POST['email'], $_POST['senha'], $fotoNome);

        header("Location: login.php");
        exit;
    }
}

include "../templates/header.php";
?>

<style>
    body {
        body {
        background: #1a1a1a;

        background-image: url('assets/fundocadastro.jpeg'); 
        background-size: cover; 
        background-repeat: no-repeat;
        background-position: center center;
        background-attachment: fixed;

        background: #1a1a1a;
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
    }
    }
    .container-auth {
        max-width: 420px;
        margin: 60px auto;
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
    }

    .container-auth label {
        font-weight: bold;
        color: #ddd;
    }

    .container-auth input[type="text"],
    .container-auth input[type="email"],
    .container-auth input[type="password"] {
        width: 100%;
        padding: 10px;
        margin: 6px 0 15px 0;
        border-radius: 6px;
        border: 1px solid #444;
        background: #111;
        color: white;
        font-size: 15px;
    }

    .container-auth button[type="submit"] {
        width: 100%;
        background: #3fa9f5;
        color: black;
        border: none;
        padding: 12px;
        border-radius: 6px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    .container-auth button[type="submit"]:hover {
        background: #6ec4ff;
    }

    .erro-msg {
        text-align: center;
        color: #ff6b6b;
        font-weight: bold;
        margin-bottom: 15px;
    }
    
    .file-input-wrapper {
        display: flex;
        align-items: center;
        margin: 6px 0 15px 0;
        border: 1px solid #444;
        border-radius: 6px;
        background: #111;
        overflow: hidden;
    }

    .file-input-wrapper input[type="file"] {
        display: none;
    }

    .custom-file-button {
        background-color: #000000;
        color: #3fa9f5;
        padding: 10px 15px;
        cursor: pointer;
        font-weight: bold;
        transition: background-color 0.3s;
        flex-shrink: 0;
        order: 2;
    }

    .custom-file-button:hover {
        background-color: #0a0a0a;
    }

    .file-name {
        flex-grow: 1;
        padding: 10px;
        color: #ddd;
        order: 1;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>


<div class="container-auth">
    <h2>Criar Conta</h2>

    <?php if (!empty($erro)): ?>
        <p class="erro-msg"><?= $erro ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Nome:</label>
        <input type="text" name="nome" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Senha:</label>
        <input type="password" name="senha" required>

        <label>Foto de Perfil:</label>
        <div class="file-input-wrapper">
            <input type="file" name="foto" id="inputFoto" accept="image/*">
            
            <label for="inputFoto" class="custom-file-button">Escolher arquivo</label>
            
            <span class="file-name" id="fileNameDisplay">Nenhum arquivo escolhido</span>
        </div>
        <button type="submit">Criar Conta</button>
    </form>
</div>

<?php include "../templates/footer.php"; ?>

<script>
    const inputFoto = document.getElementById('inputFoto');
    const fileNameDisplay = document.getElementById('fileNameDisplay');

    inputFoto.addEventListener('change', function() {
        if (this.files && this.files.length > 0) {
            fileNameDisplay.textContent = this.files[0].name;
        } else {
            fileNameDisplay.textContent = 'Nenhum arquivo escolhido';
        }
    });
</script>