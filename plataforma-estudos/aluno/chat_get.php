<?php
require '../config/db.php';

// Busca mensagens da tabela 'chat'
$sql = "SELECT c.mensagem, u.nome, u.tipo, c.data_envio 
        FROM chat c
        JOIN usuarios u ON c.usuario_id = u.id
        ORDER BY c.data_envio ASC";
$stmt = $pdo->query($sql);
$mensagens = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($mensagens as $msg) {
    $nome = htmlspecialchars($msg['nome']);
    if ($msg['tipo'] === 'professor') {
        $nome = "<strong>{$nome}</strong> <span class='text-sm text-gray-500'>(Professor)</span>";
    }
    $texto = htmlspecialchars($msg['mensagem']);
    $data = date('d/m/Y H:i', strtotime($msg['data_envio']));
    
    echo "<div class='mb-2'>
            <span class='text-blue-700'>{$nome}</span> 
            <span class='text-gray-400 text-xs'>[{$data}]</span>: 
            <span>{$texto}</span>
          </div>";
}
?>
