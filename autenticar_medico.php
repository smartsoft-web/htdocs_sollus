<?php
session_start();
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = filter_var($_POST['usuario'] ?? '', FILTER_VALIDATE_EMAIL);
    $senha = $_POST['senha'] ?? '';

    if (!$usuario || !$senha) {
        $_SESSION['msg_erro'] = "Preencha email e senha.";
        header('Location: login_medico.php');
        exit;
    }

    // Buscar usuário e verificar se é medico
    $sql = "SELECT id, nome_completo, senha, tipo_usuario FROM usuarios WHERE usuario = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $user = $result->fetch_assoc()) {
        if ($user['tipo_usuario'] !== 'medico') {
            $_SESSION['msg_erro'] = "Acesso negado: usuário não é médico.";
            header('Location: login_medico.php');
            exit;
        }

        if (password_verify($senha, $user['senha'])) {
            // Login OK
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['usuario_nome'] = $user['nome_completo'];
            $_SESSION['usuario_tipo'] = $user['tipo_usuario'];

            // Redireciona para dashboard médico
            header('Location: dashboard_medico.php');
            exit;
        } else {
            $_SESSION['msg_erro'] = "Senha incorreta.";
            header('Location: login_medico.php');
            exit;
        }
    } else {
        $_SESSION['msg_erro'] = "Usuário não encontrado.";
        header('Location: login_medico.php');
        exit;
    }
} else {
    // Acesso direto ao script não permitido
    header('Location: login_medico.php');
    exit;
}
