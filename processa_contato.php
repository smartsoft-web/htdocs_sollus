<?php
session_start();
include 'conexao.php';

// Função para limpar dados (basicamente trim e htmlspecialchars)
function limpar($data) {
    return htmlspecialchars(trim($data));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = limpar($_POST['nome'] ?? '');
    $email = limpar($_POST['email'] ?? '');
    $assunto = limpar($_POST['assunto'] ?? '');
    $mensagem = limpar($_POST['mensagem'] ?? '');

    // Validação simples
    if (empty($nome) || empty($email) || empty($assunto) || empty($mensagem)) {
        die("Por favor, preencha todos os campos.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Email inválido.");
    }

    // Preparar e executar inserção
    $stmt = $conn->prepare("INSERT INTO contatos (nome, email, assunto, mensagem) VALUES (?, ?, ?, ?)");
    if (!$stmt) {
        die("Erro na preparação da consulta: " . $conn->error);
    }

    $stmt->bind_param("ssss", $nome, $email, $assunto, $mensagem);

    if ($stmt->execute()) {
        // Redirecionar ou mostrar mensagem de sucesso
        echo "<script>alert('Mensagem enviada com sucesso!'); window.location.href = 'index.php#contato';</script>";
    } else {
        die("Erro ao enviar a mensagem: " . $stmt->error);
    }

    $stmt->close();
    $conn->close();
} else {
    die("Acesso inválido.");
}
?>
