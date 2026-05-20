<?php
require_once 'atividades_config.php';
exigir_login(); // Protege a página, exigindo usuário autenticado [cite: 96]

$ehAdmin = (($_SESSION['tipo'] ?? '') === 'admin');
$usuarioLogadoId = (int) ($_SESSION['usuario_id'] ?? 0);

// O aluno comum visualiza apenas o próprio portfólio [cite: 97]
$alunoId = $usuarioLogadoId; 

// O administrador pode escolher outro aluno pelo parâmetro aluno_id [cite: 99]
if ($ehAdmin) {
    $alunoGet = filter_input(INPUT_GET, 'aluno_id', FILTER_VALIDATE_INT); // filter_input valida se o ID é numérico [cite: 100]
    if ($alunoGet) {
        $alunoId = $alunoGet;
    }
}

// A primeira consulta recupera nome, email, tipo e foto [cite: 107]
$stmtAluno = $pdo->prepare("SELECT id, nome, email, tipo, foto FROM usuarios WHERE id = :id LIMIT 1"); // LIMIT 1 garante apenas um aluno [cite: 121]
$stmtAluno->execute([':id' => $alunoId]);
$aluno = $stmtAluno->fetch(PDO::FETCH_ASSOC);

// Se o aluno não existir, o sistema encerra com erro 404 [cite: 122, 123]
if (!$aluno) {
    http_response_code(404);
    exit('Aluno não encontrado.');
}

// O PHP transforma registros em números para o painel [cite: 127]
$totalAtividades = (int) $pdo->query("SELECT COUNT(*) FROM atividades")->fetchColumn();

// Consulta para buscar entregas, notas e arquivos [cite: 130-136]
$stmtEntregas = $pdo->prepare("
    SELECT ea.*, a.titulo, a.valor, a.data_entrega
    FROM entregas_atividades ea
    INNER JOIN atividades a ON a.id = ea.atividade_id
    WHERE ea.aluno_id = :aluno_id
    ORDER BY ea.entregue_em DESC
");
$stmtEntregas->execute([':aluno_id' => $alunoId]);
$entregas = $stmtEntregas->fetchAll(PDO::FETCH_ASSOC);

// Os indicadores ajudam o aluno a enxergar sua evolução [cite: 147]
$totalEntregas = count($entregas);
$totalCorrigidas = 0;
$totalArquivos = 0;
$somaNotas = 0.0;
$somaValores = 0.0;

// foreach percorre todas as entregas do aluno [cite: 165]
foreach ($entregas as $entrega) {
    if ($entrega['status'] === 'corrigida') {
        $totalCorrigidas++; // O sistema conta quantas foram corrigidas [cite: 166]
        $somaNotas += (float) $entrega['nota'];
        $somaValores += (float) $entrega['valor'];
    }
    if (!empty($entrega['arquivo_nome'])) {
        $totalArquivos++; // Arquivos enviados também entram no portfólio [cite: 167, 168]
    }
}

// O percentual resume a evolução do aluno [cite: 169]
$progressoAtividades = $totalAtividades > 0 ? round(($totalEntregas / $totalAtividades) * 100) : 0;
$aproveitamento = $somaValores > 0 ? round(($somaNotas / $somaValores) * 100) : 0;

// O portfólio também mostra participação e colaboração no fórum [cite: 172, 184-186]
$sugestoes = [];
try {
    $stmtSug = $pdo->prepare("SELECT * FROM sugestoes WHERE usuario_id = :usuario_id ORDER BY criado_em DESC, id DESC");
    $stmtSug->execute([':usuario_id' => $alunoId]);
    $sugestoes = $stmtSug->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Se a tabela do fórum não existir, a página continua funcionando normalmente [cite: 187]
}
$totalSugestoes = count($sugestoes);

// Tratamento da foto de perfil
$caminho_foto = 'https://ui-avatars.com/api/?name=' . urlencode($aluno['nome'] ?? 'A') . '&background=random&color=fff';
if (!empty($aluno['foto'])) {
    $caminho_foto = filter_var($aluno['foto'], FILTER_VALIDATE_URL) ? $aluno['foto'] : 'uploads/' . $aluno['foto'];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfólio do Aluno - CEET</title>
    <link rel="stylesheet" href="style.css?v=<?= time() ?>">
    
    <script>
        const temaGuardado = localStorage.getItem('temaCEET') || 'dark';
        document.documentElement.setAttribute('data-theme', temaGuardado);
    </script>
</head>
<body>

    <div class="container">
        
        <div class="topo" style="align-items: center;">
            <div style="display: flex; align-items: center; gap: 20px;">
                <img src="<?= e($caminho_foto) ?>" alt="Foto do Aluno" style="width: 80px; height: 80px; border-radius: 50%; border: 3px solid var(--neon-purple); object-fit: cover;">
                <div>
                    <h1 style="font-size: 24px; margin-bottom: 5px;">
                        Portfólio de <span class="text-gradient"><?= e($aluno['nome']) ?></span>
                    </h1>
                    <p style="margin: 0;">🎓 <?= e($aluno['email']) ?> | <span class="badge <?= $aluno['tipo'] === 'admin' ? 'badge-roxo' : 'badge-cinza' ?>"><?= ucfirst(e($aluno['tipo'])) ?></span></p>
                </div>
            </div>
            
            <div class="acoes">
                <?php 
                // Se tiver 'aluno_id' na URL, significa que veio do Painel de Notas
                if (isset($_GET['aluno_id'])): 
                ?>
                    <a href="painel_notas.php" class="btn btn-cinza">&larr; Voltar ao Painel de Notas</a>
                <?php 
                // Se não tiver, significa que veio direto do Dashboard (index.php)
                else: 
                ?>
                    <a href="index.php" class="btn btn-cinza">&larr; Voltar ao Dashboard</a>
                <?php endif; ?>
                
                <button id="btn-tema" class="btn btn-cinza" style="font-size: 18px;" title="Alternar Tema">🌓</button>
            </div>
        </div>

        <div class="cards-dashboard">
            <div class="card-indicador" style="border-top: 4px solid var(--neon-blue);">
                <span>Entregas Realizadas</span>
                <strong style="color: var(--neon-blue);"><?= $totalEntregas ?> <small style="font-size: 14px; color: var(--text-muted);">/ <?= $totalAtividades ?></small></strong>
            </div>
            <div class="card-indicador" style="border-top: 4px solid var(--neon-green);">
                <span>Atividades Corrigidas</span>
                <strong style="color: var(--neon-green);"><?= $totalCorrigidas ?></strong>
            </div>
            <div class="card-indicador" style="border-top: 4px solid var(--neon-yellow);">
                <span>Arquivos Enviados</span>
                <strong style="color: var(--neon-yellow);"><?= $totalArquivos ?></strong>
            </div>
            <div class="card-indicador" style="border-top: 4px solid var(--neon-pink);">
                <span>Ideias no Fórum</span>
                <strong style="color: var(--neon-pink);"><?= $totalSugestoes ?></strong>
            </div>
        </div>

        <div class="progresso-box" style="margin-top: 30px;">
            <div class="progresso-info">
                <span>Engajamento (Entregas x Total de Atividades)</span>
                <span style="color: var(--neon-blue);"><?= $progressoAtividades ?>%</span>
            </div>
            <div class="barra" style="margin-bottom: 25px;">
                <div class="barra-preenchida" style="width: <?= $progressoAtividades ?>%; background: linear-gradient(90deg, #00d2ff, #3a7bd5); box-shadow: 0 0 10px rgba(0, 210, 255, 0.4);"></div>
            </div>

            <div class="progresso-info">
                <span>Aproveitamento (Notas Recebidas x Notas Possíveis)</span>
                <span style="color: <?= $aproveitamento >= 60 ? 'var(--neon-green)' : 'var(--neon-red)' ?>;"><?= $aproveitamento ?>%</span>
            </div>
            <div class="barra">
                <?php $corAproveitamento = $aproveitamento >= 60 ? 'linear-gradient(90deg, #11998e, #38ef7d)' : 'linear-gradient(90deg, #ff416c, #ff4b2b)'; ?>
                <div class="barra-preenchida" style="width: <?= $aproveitamento ?>%; background: <?= $corAproveitamento ?>; box-shadow: none;"></div>
            </div>
        </div>

        <div class="tabela-container" style="margin-top: 30px;">
            <h2 style="margin-top: 0; margin-bottom: 15px; font-size: 20px;">📋 Histórico de Entregas</h2>
            
            <?php if ($totalEntregas > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th style="width: 30%;">Atividade</th>
                        <th style="width: 15%;">Data</th>
                        <th style="width: 15%;">Status</th>
                        <th style="width: 15%;">Nota</th>
                        <th style="width: 25%;">Feedback</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($entregas as $e): ?>
                    <tr>
                        <td>
                            <strong><?= e($e['titulo']) ?></strong><br>
                            <?php if (!empty($e['arquivo_nome'])): ?>
                                <a href="uploads/entregas/<?= e($e['arquivo_nome']) ?>" target="_blank" style="font-size: 12px; color: var(--neon-blue); text-decoration: none;">📎 Ver Anexo</a>
                            <?php endif; ?>
                        </td>
                        <td style="font-size: 13px; color: var(--text-muted);">
                            <?= date('d/m/Y H:i', strtotime($e['entregue_em'])) ?>
                        </td>
                        <td>
                            <span class="badge <?= $e['status'] === 'corrigida' ? 'badge-verde' : 'badge-amarelo' ?>">
                                <?= ucfirst($e['status']) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($e['status'] === 'corrigida'): ?>
                                <strong style="color: var(--neon-green);"><?= number_format($e['nota'], 1, ',', '.') ?></strong>
                                <small style="color: var(--text-muted);">/ <?= number_format($e['valor'], 1, ',', '.') ?></small>
                            <?php else: ?>
                                <span style="color: var(--text-muted);">-</span>
                            <?php endif; ?>
                        </td>
                        <td style="font-size: 13px; color: var(--text-muted);">
                            <?= $e['feedback'] ? e($e['feedback']) : '<i>Sem feedback ainda</i>' ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
                <div class="info">Nenhuma atividade entregue por este aluno até o momento.</div>
            <?php endif; ?>
        </div>

        <div class="lista-box" style="margin-top: 30px;">
            <h2 style="margin-top: 0; font-size: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 15px;">💡 Sugestões no Fórum</h2>
            
            <?php if ($totalSugestoes > 0): ?>
                <?php foreach ($sugestoes as $sug): ?>
                    <div class="lista-item" style="flex-direction: column; align-items: flex-start; gap: 10px;">
                        <div style="display: flex; justify-content: space-between; width: 100%;">
                            <span class="badge <?= $sug['status'] === 'respondida' ? 'badge-verde' : ($sug['status'] === 'em_analise' ? 'badge-amarelo' : 'badge-azul') ?>">
                                Status: <?= ucfirst(str_replace('_', ' ', $sug['status'] ?? 'aberta')) ?>
                            </span>
                            <small style="color: var(--text-muted);"><?= date('d/m/Y', strtotime($sug['criado_em'])) ?></small>
                        </div>
                        <p style="margin: 0; color: var(--text-main);"><strong>Problema:</strong> <?= e($sug['problema']) ?></p>
                        
                        <?php if (!empty($sug['resposta_professor'])): ?>
                            <div style="margin-top: 5px; padding: 10px; background: rgba(0, 230, 118, 0.05); border-left: 3px solid var(--neon-green); border-radius: 4px; width: 100%;">
                                <small style="color: var(--neon-green); font-weight: bold;">Resposta do Professor:</small><br>
                                <span style="font-size: 13px; color: var(--text-muted);"><?= e($sug['resposta_professor']) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="info" style="background: transparent; border: none;">Nenhuma sugestão enviada para o fórum ainda.</div>
            <?php endif; ?>
        </div>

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