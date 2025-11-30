<?php
session_start();

// Limpa todas as variáveis de sessão
$_SESSION = [];

// Destroi a sessão
session_destroy();

// Remove cookies de login
if (isset($_COOKIE['email'])) {
    setcookie("email", "", time() - 3600, "/");
}
if (isset($_COOKIE['token_login'])) {
    setcookie("token_login", "", time() - 3600, "/");
}

// Redireciona para a página de login
header("Location: login.php");
exit;
