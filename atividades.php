<?php
require 'atividades_config.php';
exigir_login();

$ehAdmin = ($_SESSION['tipo'] ?? '') === 'admin';
$atividades = $pdo->query("SELECT * FROM atividades ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividades - CEET</title>
    <link rel="stylesheet" href="style.css?v=<?= time() ?>">
    <script>
        // Verifica se existe um tema guardado. Se não houver, assume o 'dark' como padrão.
        const temaGuardado = localStorage.getItem('temaCEET') || 'dark';
        document.documentElement.setAttribute('data-theme', temaGuardado);
    </script>
</head>
<body>
    <div class="container">
        
        <div class="topo">
            <div>
                <h1>📝 Atividades</h1>
                <p>Gerencie e acompanhe os trabalhos e avaliações da disciplina.</p>
            </div>
            <div class="acoes">
                <a href="index.php" class="btn btn-cinza">&larr; Voltar</a>
                <a href="painel_notas.php" class="btn btn-azul">📊 Painel de Notas</a>
                <?php if ($ehAdmin): ?>
                    <a href="atividade_form.php" class="btn btn-verde">+ Nova Atividade</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="lista-atividades">
            <?php foreach ($atividades as $ativ): 
                // Lógica simples para verificar se o prazo já venceu
                $prazo_vencido = date('Y-m-d') > $ativ['data_entrega'];
            ?>
                <div class="atividade-card">
                    <div class="sugestao-header" style="margin-bottom: 12px; padding-bottom: 12px;">
                        <div>
                            <h3 style="margin: 0; color: #2c3e50; font-size: 20px;"><?= e($ativ['titulo']) ?></h3>
                        </div>
                        <div>
                            <span class="badge <?= $ativ['status'] === 'aberta' ? 'badge-verde' : 'badge-cinza' ?>">
                                <?= ucfirst($ativ['status']) ?>
                            </span>
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 18px;">
                        <span class="badge badge-azul" style="font-size: 13px;">
                            Valor: <?= number_format($ativ['valor'], 2, ',', '.') ?> pts
                        </span>
                        
                        <span class="badge <?= $prazo_vencido ? 'badge-vermelho' : 'badge-amarelo' ?>" style="font-size: 13px; margin-left: 5px;">
                            Prazo: <?= date('d/m/Y', strtotime($ativ['data_entrega'])) ?>
                        </span>
                    </div>
                    
                    <a href="atividade_ver.php?id=<?= $ativ['id'] ?>" class="btn btn-azul">
                        <?= $ehAdmin ? 'Ver Detalhes / Corrigir' : 'Ver Detalhes / Entregar' ?> &rarr;
                    </a>
                </div>
            <?php endforeach; ?>
            
            <?php if(empty($atividades)): ?>
                <div class="info" style="text-align: left; padding: 20px; background: #fff; border-radius: 8px; border: 1px solid #e9ecef;">
                    Nenhuma atividade cadastrada no momento.
                </div>
            <?php endif; ?>
        </div>
        
    </div>
</body>
</html>