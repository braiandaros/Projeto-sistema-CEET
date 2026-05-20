<?php
require 'config.php';
exigir_admin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// [Melhoria] Redirecionamento silencioso se o ID for inválido
if (!$id) {
    header('Location: index.php');
    exit;
}

// [Melhoria] Erro estilizado em vez de "tela branca" se tentar excluir a si mesmo
if ($id === (int) ($_SESSION['usuario_id'] ?? 0)) {
    die('
    <!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <title>Erro ao Excluir</title>
        <link rel="stylesheet" href="style.css?v=' . time() . '">
    </head>
    <body class="login-body">
        <div class="box" style="text-align: center;">
            <h1 style="color: #dc3545; margin-bottom: 10px;">⚠️ Ação Inválida</h1>
            <div class="erro" style="margin-bottom: 20px;">Você não pode excluir a sua própria conta enquanto estiver logado no sistema.</div>
            <a href="index.php" class="btn btn-cinza" style="display:inline-block;">&larr; Voltar ao Painel</a>
        </div>
    </body>
    </html>
    ');
}

try {
    // [Melhoria] Apaga a foto de perfil local do servidor ANTES de deletar o usuário
    $stmt_foto = $pdo->prepare('SELECT foto FROM usuarios WHERE id = :id');
    $stmt_foto->execute([':id' => $id]);
    $usuario = $stmt_foto->fetch();
    
    // Verifica se tem foto e se não é um link da internet
    if ($usuario && !empty($usuario['foto']) && !filter_var($usuario['foto'], FILTER_VALIDATE_URL)) {
        $caminho_foto = 'uploads/' . $usuario['foto'];
        if (file_exists($caminho_foto)) {
            unlink($caminho_foto); // Apaga o arquivo físico da pasta
        }
    }

    // Executa a exclusão no banco de dados
    $sql = 'DELETE FROM usuarios WHERE id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);

    header('Location: index.php');
    exit;

} catch (PDOException $e) {
    // [Melhoria] Proteção contra restrição de chave estrangeira
    die('
    <!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <title>Erro ao Excluir</title>
        <link rel="stylesheet" href="style.css?v=' . time() . '">
    </head>
    <body class="login-body">
        <div class="box" style="text-align: center;">
            <h1 style="color: #dc3545; margin-bottom: 10px;">⚠️ Erro de Dependência</h1>
            <div class="erro" style="margin-bottom: 20px;">
                Não foi possível excluir este usuário pois ele possui registros ativos vinculados a ele (ex: sugestões no fórum ou atividades entregues).
            </div>
            <a href="index.php" class="btn btn-cinza" style="display:inline-block;">&larr; Voltar ao Painel</a>
        </div>
    </body>
    </html>
    ');
}
?>