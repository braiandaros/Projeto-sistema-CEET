<?php
require 'atividades_config.php';
exigir_login();

// Consulta SQL avançada para gerar o boletim de todos os alunos
$sql = "SELECT u.id, u.nome, u.email,
        COUNT(e.id) AS entregas,
        SUM(CASE WHEN e.status = 'corrigida' THEN 1 ELSE 0 END) AS corrigidas,
        COALESCE(SUM(CASE WHEN e.status = 'corrigida' THEN e.nota ELSE 0 END), 0) AS nota_total,
        COALESCE(SUM(CASE WHEN e.status = 'corrigida' THEN a.valor ELSE 0 END), 0) AS valor_total
        FROM usuarios u
        LEFT JOIN entregas_atividades e ON e.aluno_id = u.id
        LEFT JOIN atividades a ON a.id = e.atividade_id
        WHERE u.tipo <> 'admin'
        GROUP BY u.id, u.nome, u.email";

$boletins = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel de Notas - CEET</title>
    <link rel="stylesheet" href="style.css?v=<?= time() ?>">
    <script>
        // Verifica se existe um tema guardado. Se não houver, assume o 'dark' como padrão.
        const temaGuardado = localStorage.getItem('temaCEET') || 'dark';
        document.documentElement.setAttribute('data-theme', temaGuardado);
    </script>
</head>
<body>
    <div class="container" style="max-width: 1000px;">
        
        <div class="topo">
            <div>
                <h1>📊 Painel Geral de Notas</h1>
                <p>Acompanhamento de entregas e aproveitamento acumulado dos alunos.</p>
            </div>
            <div class="acoes">
                <a href="atividades.php" class="btn btn-cinza">&larr; Voltar para Atividades</a>
            </div>
        </div>

        <div class="tabela-container">
            <table>
                <thead>
                    <tr>
                        <th style="text-align: left;">Aluno</th>
                        <th>Entregas Feitas</th>
                        <th>Já Corrigidas</th>
                        <th>Nota Acumulada</th>
                        <th>Aproveitamento</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($boletins as $b): 
                        $aproveitamento = 0;
                        if ($b['valor_total'] > 0) {
                            $aproveitamento = round(($b['nota_total'] / $b['valor_total']) * 100);
                        }
                        // [Melhoria] Uso das cores oficiais do sistema para o desempenho
                        $classe_badge = $aproveitamento >= 60 ? 'badge-verde' : 'badge-vermelho';
                    ?>
                    <tr>
                        <td style="text-align: left;">
                            <a href="meu_portfolio.php?aluno_id=<?= (int)$b['id'] ?>" style="color: var(--neon-blue); font-size: 16px; font-weight: bold; text-decoration: none;">
                                <?= e($b['nome'] ?? 'Aluno') ?>
                            </a><br>
                            <small style="color: var(--text-muted);"><?= e($b['email'] ?? '') ?></small>
                        </td>
                        <td><?= (int)$b['entregas'] ?></td>
                        <td><?= (int)$b['corrigidas'] ?></td>
                        <td>
                            <strong style="color: #0d6efd;"><?= number_format($b['nota_total'], 2, ',', '.') ?> pts</strong> <br>
                            <small style="color: #666;">de <?= number_format($b['valor_total'], 2, ',', '.') ?> totais</small>
                        </td>
                        <td>
                            <span class="badge <?= $classe_badge ?>" style="font-size: 14px; padding: 6px 12px;">
                                <?= $aproveitamento ?>%
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <?php if(empty($boletins)): ?>
                <div class="info" style="text-align: center; margin-top: 20px;">
                    Nenhum aluno cadastrado para exibir notas.
                </div>
            <?php endif; ?>
        </div>
        
        <div class="info" style="margin-top: 20px; text-align: left;">
            <strong>Dica:</strong> O cálculo de aproveitamento considera apenas as atividades que já foram <strong>corrigidas</strong> pelo professor.
        </div>

    </div>
</body>
</html>