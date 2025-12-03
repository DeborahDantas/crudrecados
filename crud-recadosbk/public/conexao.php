<?php
$host = "localhost";
$dbname = "mural";
$user = "root";
$password = "bdjmf";

try {
    $conexao = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro ao conectar com o Banco de Dados: " . $e->getMessage());
}
?>