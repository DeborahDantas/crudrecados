<?php

class Usuario {
    private $conexao;
    
    public function __construct(PDO $conexao) {
        $this->conexao = $conexao;
    }

    public function buscarPorEmail($email) {
        $sql = "SELECT * FROM usuarios WHERE email = :email";
        try {
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(':email', $email);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC); 
        } catch (PDOException $e) {
            error_log("Erro ao buscar usuário por email: " . $e->getMessage());
            return false;
        }
    }

    public function criar($nome, $email, $senha, $fotoNome = null) {
        $sql = "INSERT INTO usuarios (nome, email, senha, foto) VALUES (:nome, :email, :senha, :foto)";
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
        
        try {
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(':nome', $nome);
            $stmt->bindValue(':email', $email);
            $stmt->bindValue(':senha', $senhaHash);
            $stmt->bindValue(':foto', $fotoNome);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao criar usuário: " . $e->getMessage());
            return false;
        }
    }

    public function login($email, $senha) {
        $user = $this->buscarPorEmail($email);
        
        if ($user && password_verify($senha, $user['senha'])) {
            return $user;
        }
        return false;
    }

    public function buscarConfiguracoes($id) {
        $sql = "SELECT notif_email, notif_sistema, priv_email, priv_online FROM usuarios WHERE id = :id";
        try {
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC); 
        } catch (PDOException $e) {
            error_log("Erro ao buscar configurações: " . $e->getMessage());
            return false;
        }
    }

    public function atualizarNotificacoes($id, $notif_email, $notif_sistema) {
        $sql = "UPDATE usuarios SET notif_email = :email, notif_sistema = :sistema WHERE id = :id";
        try {
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(':email', $notif_email, PDO::PARAM_INT);
            $stmt->bindValue(':sistema', $notif_sistema, PDO::PARAM_INT);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao atualizar notificações: " . $e->getMessage());
            return false;
        }
    }
    
    public function atualizarPrivacidade($id, $priv_email, $priv_online) {
        $sql = "UPDATE usuarios SET priv_email = :email, priv_online = :online WHERE id = :id";
        try {
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(':email', $priv_email, PDO::PARAM_INT);
            $stmt->bindValue(':online', $priv_online, PDO::PARAM_INT);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao atualizar privacidade: " . $e->getMessage());
            return false;
        }
    }

    public function verificarSenha($id, $senha_fornecida) {
        $sql = "SELECT senha FROM usuarios WHERE id = :id";
        try {
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($resultado) {
                return password_verify($senha_fornecida, $resultado['senha']);
            }
            return false;
        } catch (PDOException $e) {
            error_log("Erro na verificação de senha: " . $e->getMessage());
            return false;
        }
    }

    public function excluirConta($id) {
        $sql = "DELETE FROM usuarios WHERE id = :id";
        try {
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao excluir conta: " . $e->getMessage());
            return false;
        }
    }
}
?>