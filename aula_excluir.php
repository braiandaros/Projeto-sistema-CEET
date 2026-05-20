<?php
require 'aulas_config.php';

// Proteção rigorosa: Apenas administradores podem excluir registros[cite: 174, 175].
exigir_admin(); 

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Melhoria 1: Se o ID for inválido ou não existir, redireciona em vez de dar tela branca
if (!$id) {
    header('Location: aulas.php');
    exit;
}

try {
    $stmt = $pdo->prepare('DELETE FROM aulas WHERE id = :id');
    $stmt->execute([':id' => $id]);
    
    // Deu tudo certo? Volta para a listagem
    header('Location: aulas.php');
    exit;
    
} catch (PDOException $e) {
    // Melhoria 2: Tratamento de erro se a aula tiver dependências (ex: atividades vinculadas)
    // Usamos o nosso CSS aqui apenas para a tela de erro ficar bonita!
    ?>
    <!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <title>Erro ao Excluir</title>
        <link rel="stylesheet" href="style.css?v=<?= time() ?>">
        <script>
            // Verifica se existe um tema guardado. Se não houver, assume o 'dark' como padrão.
            const temaGuardado = localStorage.getItem('temaCEET') || 'dark';
            document.documentElement.setAttribute('data-theme', temaGuardado);
        </script>
    </head>
    <body class="login-body">
        <div class="box">
            <h1 style="color: #dc3545;">⚠️ Não foi possível excluir</h1>
            <div class="erro">
                Esta aula não pode ser apagada porque existem <strong>atividades</strong> vinculadas a ela no banco de dados. 
                <br><br>Você precisa excluir as atividades relacionadas primeiro.
            </div>
            <a href="aulas.php" class="btn btn-cinza" style="display:block; text-align:center;">&larr; Voltar para Aulas</a>
        </div>
    </body>
    </html>
    <?php
    exit;
}
?>