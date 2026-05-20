<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ATENÇÃO: Para rodar este projeto, altere as credenciais abaixo 
// para o usuário e senha do seu banco de dados MySQL local.

$host = 'localhost';
$db   = 'ceet_sistema';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    
    // Melhoria: Tela de erro amigável caso o banco de dados caia
    http_response_code(500);
    die('
    <!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <title>Sistema Indisponível</title>
        <link rel="stylesheet" href="style.css?v=' . time() . '">
    </head>
    <body class="login-body">
        <div class="box">
            <h1 style="color: #dc3545; text-align: center;">⚠️ Falha de Conexão</h1>
            <div class="erro" style="margin-bottom: 5px;">Não foi possível conectar ao banco de dados.</div>
            <p style="color: #666; font-size: 13px; text-align: center;">Verifique se o MySQL (XAMPP/Laragon) está rodando.</p>
        </div>
    </body>
    </html>
    ');
}

function usuario_logado(): bool
{
    return isset($_SESSION['usuario_id']);
}

function exigir_login(): void
{
    if (!usuario_logado()) {
        header('Location: login.php');
        exit;
    }
}

function exigir_admin(): void
{
    exigir_login();

    if (($_SESSION['tipo'] ?? '') !== 'admin') {
        http_response_code(403);
        // Melhoria: Tela de acesso restrito estilizada em vez de tela branca
        die('
        <!DOCTYPE html>
        <html lang="pt-br">
        <head>
            <meta charset="UTF-8">
            <title>Acesso Negado</title>
            <link rel="stylesheet" href="style.css?v=' . time() . '">
        </head>
        <body class="login-body">
            <div class="box" style="text-align: center;">
                <h1 style="color: #dc3545;">⛔ Acesso Restrito</h1>
                <p style="color: #555; margin-bottom: 20px;">Você não tem permissão de Administrador para acessar esta funcionalidade.</p>
                <a href="index.php" class="btn btn-azul" style="display: inline-block;">&larr; Voltar ao Início</a>
            </div>
        </body>
        </html>
        ');
    }
}

// Melhoria: Aceita parâmetros nulos (?string) sem quebrar o sistema (ótimo para PHP 8+)
function e(?string $valor): string
{
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}
?>