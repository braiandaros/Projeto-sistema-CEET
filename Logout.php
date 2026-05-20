<?php
require 'config.php';

// 1. Limpa todas as variáveis da sessão na memória
$_SESSION = [];

// 2. Destrói a sessão no servidor
session_destroy();

// 3. Força o navegador a não guardar cache desta ação de saída
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1.
header("Pragma: no-cache"); // HTTP 1.0.
header("Expires: 0"); // Proxies.

// 4. Redireciona para o login com segurança
header('Location: login.php');
exit;
?>