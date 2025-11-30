<?php
session_start();
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome_completo']);
    $usuario = trim($_POST['usuario']);
    $senha = password_hash(trim($_POST['senha']), PASSWORD_DEFAULT);

    // Valores fixos
    $nivel = 'usuario';
    $tipo = 'usuario';

    // Validação básica
    if (empty($nome) || empty($usuario) || empty($senha)) {
        $_SESSION['msg'] = "Todos os campos obrigatórios devem ser preenchidos.";
        header("Location: cadastrar_usuario.php");
        exit;
    }

    // Verifica duplicidade
    $stmtCheck = $conn->prepare("SELECT id FROM usuarios WHERE usuario = ?");
    $stmtCheck->bind_param("s", $usuario);
    $stmtCheck->execute();
    $stmtCheck->store_result();

    if ($stmtCheck->num_rows > 0) {
        $_SESSION['msg'] = "E-mail já cadastrado.";
        header("Location: cadastrar_usuario.php");
        exit;
    }

    // Cadastro
    $stmt = $conn->prepare("INSERT INTO usuarios (nome_completo, usuario, senha, nivel_acesso, tipo_usuario) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nome, $usuario, $senha, $nivel, $tipo);

    if ($stmt->execute()) {
        $_SESSION['msg_sucesso'] = "Cadastro realizado com sucesso. Você pode entrar agora.";
        header("Location: login.php");
    } else {
        $_SESSION['msg'] = "Erro ao cadastrar: " . $stmt->error;
        header("Location: cadastrar_usuario.php");
    }
} else {
    $_SESSION['msg'] = "Requisição inválida.";
    header("Location: cadastrar_usuario.php");
}
exit;
