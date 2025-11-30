<?php
function registrarAuditoria($conn, $usuario_id, $acao, $tabela = null, $registro_id = null, $detalhes = null) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'IP desconhecido';
    $sql = "INSERT INTO auditoria (usuario_id, acao, tabela_afetada, registro_id, detalhes, ip_origem) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ississ", $usuario_id, $acao, $tabela, $registro_id, $detalhes, $ip);
    $stmt->execute();
}
?>
