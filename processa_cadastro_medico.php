<?php
session_start();
include 'conexao.php';

// Função para sanitizar entradas
function limpaTexto($str) {
    return htmlspecialchars(trim($str));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Receber e sanitizar dados
    $nome_completo = limpaTexto($_POST['nome_completo'] ?? '');
    $usuario = filter_var($_POST['usuario'] ?? '', FILTER_VALIDATE_EMAIL);
    $senha = $_POST['senha'] ?? '';
    $crm = limpaTexto($_POST['crm'] ?? '');
    $telefone = limpaTexto($_POST['telefone'] ?? '');
    $sexo = limpaTexto($_POST['sexo'] ?? '');
    $cor_raca = limpaTexto($_POST['cor_raca'] ?? '');
    $deficiencia = limpaTexto($_POST['deficiencia'] ?? 'Nenhuma');
    $endereco = limpaTexto($_POST['endereco'] ?? '');
    $bairro = limpaTexto($_POST['bairro'] ?? '');
    $cidade = limpaTexto($_POST['cidade'] ?? '');
    $pais = limpaTexto($_POST['pais'] ?? '');
    $nivel_acesso = 'medico';
    $tipo_usuario = 'medico';

    // Validações básicas
    if (!$nome_completo || !$usuario || !$senha || !$crm) {
        $_SESSION['msg_erro'] = "Por favor, preencha todos os campos obrigatórios (Nome, Email, Senha e CRM).";
        header('Location: cadastro_medico.php');
        exit;
    }

    if (strlen($senha) < 6) {
        $_SESSION['msg_erro'] = "A senha deve ter no mínimo 6 caracteres.";
        header('Location: cadastro_medico.php');
        exit;
    }

    // Verifica se usuário/email já existe
    $sqlVerifica = "SELECT id FROM usuarios WHERE usuario = ?";
    $stmt = $conn->prepare($sqlVerifica);
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $_SESSION['msg_erro'] = "Este email já está cadastrado.";
        $stmt->close();
        header('Location: cadastro_medico.php');
        exit;
    }
    $stmt->close();

    // Hashear senha
    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

    // Inserir no banco
    $sqlInsere = "INSERT INTO usuarios 
      (nome_completo, usuario, senha, crm, telefone, sexo, cor_raca, deficiencia, endereco, bairro, cidade, pais, nivel_acesso, tipo_usuario) 
      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sqlInsere);
    if ($stmt === false) {
        $_SESSION['msg_erro'] = "Erro no banco de dados: " . $conn->error;
        header('Location: cadastro_medico.php');
        exit;
    }

    $stmt->bind_param("ssssssssssssss", 
      $nome_completo, $usuario, $senha_hash, $crm, $telefone, $sexo, $cor_raca, $deficiencia, $endereco, $bairro, $cidade, $pais, $nivel_acesso, $tipo_usuario);

    if ($stmt->execute()) {
        $_SESSION['msg_sucesso'] = "Cadastro realizado com sucesso! Agora você pode fazer login.";
    } else {
        $_SESSION['msg_erro'] = "Erro ao cadastrar: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

    header('Location: cadastro_medico.php');
    exit;
} else {
    // Se acessado diretamente, redirecionar para o formulário
    header('Location: cadastro_medico.php');
    exit;
}
