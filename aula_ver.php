<?php
require 'aulas_config.php';
exigir_login();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// [Melhoria] Redireciona para a lista em vez de dar erro fatal de "tela branca" se o ID for inválido
if (!$id) {
    header('Location: aulas.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM aulas WHERE id = :id');
$stmt->execute(['id' => $id]);
$aula = $stmt->fetch();

// Redireciona também se o ID não existir no banco
if (!$aula) {
    header('Location: aulas.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($aula['titulo']) ?> - Detalhes</title>
    <link rel="stylesheet" href="style.css?v=<?= time() ?>">
    <script>
        // Verifica se existe um tema guardado. Se não houver, assume o 'dark' como padrão.
        const temaGuardado = localStorage.getItem('temaCEET') || 'dark';
        document.documentElement.setAttribute('data-theme', temaGuardado);
    </script>
</head>
<body>
    <div class="container" style="max-width: 900px;">
        <div class="box">
            
            <a href="aulas.php" class="btn btn-cinza" style="margin-bottom: 20px;">&larr; Voltar para listagem</a>
            
            <h1 style="color: #2c3e50; border-bottom: 2px solid #f0f0f0; padding-bottom: 15px; margin-bottom: 20px;">
                Aula <?= (int)$aula['ordem'] ?>: <?= e($aula['titulo']) ?>
            </h1>
            
            <div style="margin-bottom: 30px;">
                <span class="badge badge-azul">Eixo: <?= e($aula['eixo'] ?? '') ?></span>
                <span class="badge badge-cinza">Carga: <?= (int)($aula['carga_horaria'] ?? 0) ?>h</span>
                <span class="badge <?= ($aula['status'] ?? '') === 'trabalhada' ? 'badge-verde' : 'badge-amarelo' ?>">
                    Status: <?= ($aula['status'] ?? '') === 'trabalhada' ? 'Já Trabalhada' : 'A Desenvolver' ?>
                </span>
            </div>

            <h3 style="margin-top: 25px; margin-bottom: 10px; color: #0d6efd; font-size: 18px;">🎯 Objetivo</h3>
            <div style="background: #f8f9fa; padding: 15px 20px; border-radius: 8px; border-left: 5px solid #0d6efd; margin-bottom: 20px; color: #444;">
                <?= nl2br(e($aula['objetivo'] ?? '')) ?>
            </div>

            <h3 style="margin-bottom: 10px; color: #198754; font-size: 18px;">📚 Conteúdo</h3>
            <div style="background: #f8f9fa; padding: 15px 20px; border-radius: 8px; border-left: 5px solid #198754; margin-bottom: 20px; color: #444;">
                <?= nl2br(e($aula['conteudo'] ?? '')) ?: '<span style="color:#888; font-style: italic;">Nenhum conteúdo preenchido.</span>' ?>
            </div>

            <h3 style="margin-bottom: 10px; color: #fd7e14; font-size: 18px;">💻 Atividade Prática</h3>
            <div style="background: #f8f9fa; padding: 15px 20px; border-radius: 8px; border-left: 5px solid #fd7e14; margin-bottom: 25px; color: #444;">
                <?= nl2br(e($aula['atividade_pratica'] ?? '')) ?: '<span style="color:#888; font-style: italic;">Nenhuma atividade registrada.</span>' ?>
            </div>

            <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                <div style="flex: 1; min-width: 250px; background: #fff3cd; padding: 20px; border-radius: 8px; border: 1px solid #ffeeba;">
                    <h3 style="color: #856404; margin-top:0; margin-bottom:10px; font-size: 16px;">📦 Entrega Esperada</h3>
                    <p style="margin: 0; color: #666; font-weight: 500;"><?= e($aula['entrega'] ?? '') ?: 'Nenhuma' ?></p>
                </div>
                
                <div style="flex: 1; min-width: 250px; background: #d4edda; padding: 20px; border-radius: 8px; border: 1px solid #c3e6cb;">
                    <h3 style="color: #155724; margin-top:0; margin-bottom:10px; font-size: 16px;">✅ Critério de Avaliação</h3>
                    <p style="margin: 0; color: #666; font-weight: 500;"><?= e($aula['criterio'] ?? '') ?: 'Nenhum' ?></p>
                </div>
            </div>
            
        </div>
    </div>
</body>
</html>