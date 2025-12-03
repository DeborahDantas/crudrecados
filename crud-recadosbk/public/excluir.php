<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

require_once "../src/Recado.php";

if (isset($_GET['id'])) {
    $recado = new Recado();
    $id = intval($_GET['id']);
    $usuario_id = $_SESSION['usuario_id'];

    if ($recado->excluir($id, $usuario_id)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Erro ao excluir recado.";
    }
} else {
    echo "ID do recado não informado.";
}
