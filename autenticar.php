<?php
session_start();
include 'conexao.php';
include 'auditoria.php'; // ✅ Inclui a função de auditoria

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$usuario = trim($_POST['usuario']);
$senha = $_POST['senha'];

if ($usuario === '' || $senha === '') {
    $_SESSION['msg_erro'] = "Usuário e senha são obrigatórios.";
    header("Location: login.php");
    exit;
}

$stmt = $conn->prepare("SELECT id, senha, nome_completo, nivel_acesso FROM usuarios WHERE usuario = ?");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 1) {
    $usuarioDados = $resultado->fetch_assoc();
    // Verifica a senha com password_verify
    if (password_verify($senha, $usuarioDados['senha'])) {
        // Login ok
        $_SESSION['usuario_id'] = $usuarioDados['id'];
        $_SESSION['nome_completo'] = $usuarioDados['nome_completo'];
        $_SESSION['nivel_acesso'] = $usuarioDados['nivel_acesso'];

        // -----------------------------
        // ✅ Registrar auditoria de login
        // -----------------------------
        registrarAuditoria(
            $conn,
            $usuarioDados['id'],
            'Login realizado',
            'usuarios',
            $usuarioDados['id'],
            'Usuário entrou no sistema'
        );

        // Redirecionamento conforme nível de acesso
        if ($usuarioDados['nivel_acesso'] === 'admin') {
            header("Location: painel.php");
            exit;
        } else {
            header("Location: usuario.php");
            exit;
        }

    } else {
        $_SESSION['msg_erro'] = "Usuário ou senha incorretos.";
        header("Location: login.php");
        exit;
    }
} else {
    $_SESSION['msg_erro'] = "Usuário ou senha incorretos.";
    header("Location: login.php");
    exit;
}
?>
