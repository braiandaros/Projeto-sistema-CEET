<?php
require 'aulas_config.php';
exigir_login();

$aulas = $pdo->query('SELECT * FROM aulas ORDER BY ordem ASC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório de Aulas - CEET</title>
    <link rel="stylesheet" href="style.css?v=<?= time() ?>">
    
    <script>
        const temaGuardado = localStorage.getItem('temaCEET') || 'dark';
        document.documentElement.setAttribute('data-theme', temaGuardado);
    </script>

    <style>
        /* Regras exclusivas para a hora da impressão (Força Modo Claro no Papel) */
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; color: #000000 !important; margin: 0; padding: 0; }
            .container.box { box-shadow: none !important; border: none !important; padding: 0 !important; max-width: 100% !important; background: #ffffff !important; }
            th, td, h1, p, strong { color: #000000 !important; border-color: #000000 !important; }
            th { background: #f0f0f0 !important; -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    
    <div class="container no-print" style="margin-bottom: 20px; text-align: center; background: transparent; box-shadow: none; border: none; padding-top: 20px;">
        <div style="display: flex; justify-content: center; gap: 15px; flex-wrap: wrap; align-items: center;">
            <a href="aulas.php" class="btn btn-cinza">&larr; Voltar para Aulas</a>
            <button onclick="window.print()" class="btn btn-roxo" style="font-size: 16px;">🖨️ Imprimir / Salvar PDF</button>
            <button id="btn-tema" class="btn btn-cinza" style="font-size: 16px;" title="Alternar Tema">🌓</button>
        </div>
    </div>

    <div class="container box" style="max-width: 900px; padding: 50px;">
        
        <div style="text-align: center; margin-bottom: 40px; border-bottom: 2px solid var(--border-color); padding-bottom: 20px;">
            <h1 style="margin: 0; font-size: 28px; display: block; text-align: center; color: var(--text-heading);">Plano de Aulas - Programação Web</h1>
            <p style="margin: 10px 0 0 0; font-size: 14px; color: var(--text-muted);">Relatório gerado em <?= date('d/m/Y \à\s H:i') ?></p>
        </div>

        <table style="width: 100%; border-collapse: collapse; font-size: 15px;">
            <thead>
                <tr>
                    <th style="border-bottom: 2px solid var(--text-muted); padding: 12px; text-align: left;">Ord.</th>
                    <th style="border-bottom: 2px solid var(--text-muted); padding: 12px; text-align: left;">Título da Aula</th>
                    <th style="border-bottom: 2px solid var(--text-muted); padding: 12px; text-align: left;">Eixo Temático</th>
                    <th style="border-bottom: 2px solid var(--text-muted); padding: 12px; text-align: left;">Status</th>
                    <th style="border-bottom: 2px solid var(--text-muted); padding: 12px; text-align: center;">Carga (h)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($aulas as $a): ?>
                <tr>
                    <td style="border-bottom: 1px solid var(--border-color); padding: 12px;"><strong><?= (int)$a['ordem'] ?></strong></td>
                    <td style="border-bottom: 1px solid var(--border-color); padding: 12px; color: var(--text-main);"><?= e($a['titulo'] ?? '') ?></td>
                    <td style="border-bottom: 1px solid var(--border-color); padding: 12px; color: var(--text-muted);"><?= e($a['eixo'] ?? '') ?></td>
                    <td style="border-bottom: 1px solid var(--border-color); padding: 12px; font-weight: 600; color: <?= ($a['status'] ?? '') === 'trabalhada' ? 'var(--neon-green)' : 'var(--neon-yellow)' ?>;">
                        <?= ($a['status'] ?? '') === 'trabalhada' ? 'Trabalhada' : 'A Desenvolver' ?>
                    </td>
                    <td style="border-bottom: 1px solid var(--border-color); padding: 12px; text-align: center; color: var(--text-main);"><?= (int)($a['carga_horaria'] ?? 0) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <?php if(empty($aulas)): ?>
            <p style="text-align: center; padding: 30px; font-style: italic; color: var(--text-muted);">Nenhuma aula registrada para constar neste relatório.</p>
        <?php endif; ?>
        
    </div>

    <script>
        const btnTema = document.getElementById('btn-tema');
        const html = document.documentElement;

        if (btnTema) {
            btnTema.addEventListener('click', () => {
                const temaAtual = html.getAttribute('data-theme');
                const novoTema = temaAtual === 'light' ? 'dark' : 'light';
                
                html.setAttribute('data-theme', novoTema);
                localStorage.setItem('temaCEET', novoTema);
            });
        }
    </script>
</body>
</html>