<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

$stmt = $conn->prepare("SELECT nivel_acesso, tipo_usuario FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $row = $result->fetch_assoc()) {
    $nivel = trim(strtolower($row['nivel_acesso']));
    $tipo = trim(strtolower($row['tipo_usuario']));
    
    // Prioriza o nível de acesso
    if ($nivel !== '') {
        $perfil = $nivel;
    } elseif ($tipo !== '') {
        $perfil = $tipo;
    } else {
        // Nenhum perfil válido encontrado
        $_SESSION['msg_erro'] = "Perfil de acesso inválido.";
        header("Location: login.php");
        exit;
    }

    // Redireciona conforme perfil
    if ($perfil === 'admin') {
        header("Location: painel.php");
        exit;
    } elseif ($perfil === 'fornecedores') {
        header("Location: fornecedor_licitacoes.php");
        exit;
    } elseif ($perfil === 'usuario') {
        header("Location: usuario.php");
        exit;
    } else {
        $_SESSION['msg_erro'] = "Perfil de acesso inválido.";
        header("Location: login.php");
        exit;
    }
} else {
    $_SESSION['msg_erro'] = "Usuário não encontrado.";
    header("Location: login.php");
    exit;
}
?>

?>
