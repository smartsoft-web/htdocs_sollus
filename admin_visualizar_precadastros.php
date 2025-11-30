<?php
include 'conexao.php';

$sql = "SELECT lp.id, u.nome_fantasia, l.titulo, lp.data_cadastro, lp.status
        FROM licitacoes_precadastro lp
        JOIN usuarios u ON lp.fornecedor_id = u.id
        JOIN licitacoes l ON lp.licitacao_id = l.id
        ORDER BY lp.data_cadastro DESC";

$res = $conn->query($sql);
?>

<h2>Pré-Cadastros em Licitações</h2>
<table border="1" cellpadding="5">
<tr>
  <th>Fornecedor</th>
  <th>Licitação</th>
  <th>Data</th>
  <th>Status</th>
</tr>

<?php while($row = $res->fetch_assoc()): ?>
<tr>
  <td><?= htmlspecialchars($row['nome_fantasia']) ?></td>
  <td><?= htmlspecialchars($row['titulo']) ?></td>
  <td><?= $row['data_cadastro'] ?></td>
  <td><?= $row['status'] ?></td>
</tr>
<?php endwhile; ?>
</table>
