<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Código problemático para testar
echo "Teste iniciado<br>";

// Tente incluir seu arquivo que dá erro
include 'admin_licitacoes.php';

echo "<br>Teste finalizado";
