<?php
session_start();
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'] ?? '';
    $senha = $_POST['senha'] ?? '';
    $btn_login = $_POST['btn_login'] ?? 'usuario'; // default

    if (!$usuario || !$senha) {
        die("Preencha usuário e senha.");
    }

    // Busca o usuário
    $stmt = $conn->prepare("SELECT id, senha, nivel_acesso, tipo_usuario FROM usuarios WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $user = $result->fetch_assoc()) {
        if (password_verify($senha, $user['senha'])) {
            // Se clicou em login fornecedor, verifica se é fornecedor
            if ($btn_login === 'fornecedor') {
                if (strtolower($user['nivel_acesso']) !== 'fornecedores' && strtolower($user['tipo_usuario']) !== 'fornecedores') {
                    die("Acesso negado: este usuário não é fornecedor.");
                }
                // login fornecedor OK
                $_SESSION['usuario_id'] = $user['id'];
                header("Location: painel_fornecedores.php");
                exit;
            }

            // Se clicou em login usuário normal (ou outro)
            $_SESSION['usuario_id'] = $user['id'];

            // Redireciona conforme nível/tipo
            $nivel = strtolower($user['nivel_acesso']);
            $tipo = strtolower($user['tipo_usuario']);
            $perfil = $nivel ?: $tipo;

            if ($perfil === 'admin') {
                header("Location: painel.php");
            } elseif ($perfil === 'fornecedores') {
                header("Location: painel_fornecedores.php");
            } else {
                header("Location: usuario.php");
            }
            exit;
        } else {
            die("Senha incorreta.");
        }
    } else {
        die("Usuário não encontrado.");
    }
}
?>
