<?php
require 'config.php';

// Se não vier de um formulário POST, chuta de volta pro login
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';

// Verifica se os campos estão em branco
if ($email === '' || $senha === '') {
    header('Location: login.php?erro=' . urlencode('Preencha e-mail e senha.'));
    exit;
}

// [Melhoria] Fail Fast: Se nem sequer tem formato de e-mail, já recusa sem gastar processamento do banco
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: login.php?erro=' . urlencode('E-mail ou senha inválidos.'));
    exit;
}

// Busca o usuário no banco
$stmt = $pdo->prepare('SELECT * FROM usuarios WHERE email = :email LIMIT 1');
$stmt->execute([':email' => $email]);
$user = $stmt->fetch();

// Valida se o usuário existe e se a senha bate com a criptografia
if ($user && password_verify($senha, $user['senha'])) {
    
    // [Melhoria Crítica] Previne ataques de "Session Fixation" gerando um novo ID de sessão seguro
    session_regenerate_id(true);

    // Registra os dados do usuário na sessão
    $_SESSION['usuario_id'] = $user['id'];
    $_SESSION['nome'] = $user['nome'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['tipo'] = $user['tipo'] ?? 'usuario';
    $_SESSION['foto'] = $user['foto'] ?? null; // Útil para carregar no topo do Dashboard

    // Redireciona para o painel
    header('Location: index.php');
    exit;
}

// Se errou a senha ou o e-mail não existe, dá uma mensagem genérica por segurança
header('Location: login.php?erro=' . urlencode('E-mail ou senha inválidos.'));
exit;
?>