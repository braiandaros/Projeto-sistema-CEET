<?php
require 'atividades_config.php';
exigir_login();

$id_atividade = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id_atividade) exit('Atividade não encontrada.');

$ehAdmin = ($_SESSION['tipo'] ?? '') === 'admin';
$usuario_id = $_SESSION['usuario_id'];

// Busca os dados da Atividade
$stmt = $pdo->prepare("SELECT * FROM atividades WHERE id = :id");
$stmt->execute(['id' => $id_atividade]);
$atividade = $stmt->fetch();
if (!$atividade) exit('Atividade não encontrada.');

// Se for Aluno: Busca se ele já enviou algo
$minha_entrega = null;
if (!$ehAdmin) {
    $stmt = $pdo->prepare("SELECT * FROM entregas_atividades WHERE atividade_id = :atv_id AND aluno_id = :aluno_id");
    $stmt->execute(['atv_id' => $id_atividade, 'aluno_id' => $usuario_id]);
    $minha_entrega = $stmt->fetch();
}

// Se for Professor: Busca TODAS as entregas desta atividade para corrigir
$todas_entregas = [];
if ($ehAdmin) {
    $stmt = $pdo->prepare("SELECT e.*, u.nome FROM entregas_atividades e JOIN usuarios u ON e.aluno_id = u.id WHERE atividade_id = :atv_id ORDER BY e.id DESC");
    $stmt->execute(['atv_id' => $id_atividade]);
    $todas_entregas = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($atividade['titulo']) ?> - Detalhes</title>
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
            <a href="atividades.php" class="btn btn-cinza" style="margin-bottom: 20px;">&larr; Voltar para Atividades</a>
            
            <h1 style="text-align: left; margin-bottom: 10px;"><?= e($atividade['titulo']) ?></h1>
            
            <div style="margin-bottom: 20px;">
                <span class="badge badge-azul">Valor: <?= number_format($atividade['valor'], 2, ',', '.') ?> pts</span> 
                
                <span class="badge <?= date('Y-m-d') > $atividade['data_entrega'] ? 'badge-vermelho' : 'badge-amarelo' ?>">
                    Prazo: <?= date('d/m/Y', strtotime($atividade['data_entrega'])) ?>
                </span>
                
                <span class="badge <?= $atividade['status'] === 'aberta' ? 'badge-verde' : 'badge-cinza' ?>">
                    Status: <?= ucfirst($atividade['status']) ?>
                </span>
            </div>
            
            <hr>
            <div style="font-size: 16px; color: #444; line-height: 1.8;">
                <?= nl2br(e($atividade['descricao'])) ?>
            </div>
        </div>

        <?php if (!$ehAdmin): ?>
            <div class="box">
                <h2 style="margin-bottom: 15px;">Sua Entrega</h2>
                
                <?php if ($minha_entrega): ?>
                    <div class="entrega-box">
                        <div class="sugestao-header" style="margin-bottom: 10px;">
                            <div>
                                <strong>Enviado em:</strong> <small style="color: #888;"><?= date('d/m/Y H:i', strtotime($minha_entrega['entregue_em'] ?? 'now')) ?></small>
                            </div>
                            <div>
                                <span class="badge <?= $minha_entrega['status'] === 'corrigida' ? 'badge-verde' : 'badge-amarelo' ?>">
                                    <?= $minha_entrega['status'] === 'corrigida' ? 'Corrigida ✅' : 'Aguardando correção ⏳' ?>
                                </span>
                            </div>
                        </div>
                        
                        <p><strong>Sua Resposta:</strong><br><?= nl2br(e($minha_entrega['resposta'])) ?></p>
                        
                        <?php if ($minha_entrega['link_github']): ?>
                            <p style="margin-top: 10px;"><strong>Link:</strong> <a href="<?= e($minha_entrega['link_github']) ?>" target="_blank" class="link-editar"><?= e($minha_entrega['link_github']) ?></a></p>
                        <?php endif; ?>
                        
                        <?php if ($minha_entrega['arquivo_nome']): ?>
                            <p style="margin-top: 10px;"><strong>Arquivo:</strong> <a href="uploads/entregas/<?= e($minha_entrega['arquivo_nome']) ?>" target="_blank" download class="link-editar">📦 Baixar Anexo</a></p>
                        <?php endif; ?>
                        
                        <?php if ($minha_entrega['status'] === 'corrigida'): ?>
                            <div class="resposta-prof">
                                <h3 style="color: #198754; font-size: 18px; margin-bottom: 10px;">👨‍🏫 Avaliação do Professor</h3>
                                <p><strong>Nota:</strong> <span class="badge badge-verde" style="font-size: 14px;"><?= number_format($minha_entrega['nota'], 2, ',', '.') ?> / <?= number_format($atividade['valor'], 2, ',', '.') ?></span></p>
                                <p style="margin-top: 10px;"><strong>Feedback:</strong><br><?= nl2br(e($minha_entrega['feedback'])) ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <form action="entrega_salvar.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="atividade_id" value="<?= $atividade['id'] ?>">
                        
                        <label>Sua Resposta / Texto:</label>
                        <textarea name="resposta" rows="5" required placeholder="Escreva sua resposta detalhada aqui..."></textarea>
                        
                        <label>Link (Opcional - Ex: GitHub, Google Drive):</label>
                        <input type="url" name="link_github" placeholder="https://...">
                        
                        <label>Arquivo Anexo (Opcional - Máx 10MB):</label>
                        <input type="file" name="arquivo_entrega" accept=".zip,.rar,.pdf,.doc,.docx,.jpg,.png" style="padding: 10px; background: #f8f9fa;">
                        
                        <button type="submit" class="btn-azul">Enviar Atividade</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($ehAdmin): ?>
            <div class="box">
                <h2 style="margin-bottom: 15px;">Entregas dos Alunos</h2>
                <?php foreach ($todas_entregas as $ent): ?>
                    <div class="entrega-box">
                        <div class="sugestao-header">
                            <div>
                                <strong style="font-size: 18px; color: #0d6efd;">👤 <?= e($ent['nome']) ?></strong>
                            </div>
                            <div>
                                <span class="badge <?= $ent['status'] === 'corrigida' ? 'badge-verde' : 'badge-amarelo' ?>">
                                    <?= $ent['status'] === 'corrigida' ? 'Corrigida' : 'Pendente' ?>
                                </span>
                            </div>
                        </div>
                        
                        <p><strong>Resposta:</strong><br> <?= nl2br(e($ent['resposta'])) ?></p>
                        
                        <?php if ($ent['link_github']): ?>
                            <p style="margin-top: 10px;"><strong>Link:</strong> <a href="<?= e($ent['link_github']) ?>" target="_blank" class="link-editar"><?= e($ent['link_github']) ?></a></p>
                        <?php endif; ?>
                        
                        <?php if ($ent['arquivo_nome']): ?>
                            <p style="margin-top: 10px;"><strong>Anexo:</strong> <a href="uploads/entregas/<?= e($ent['arquivo_nome']) ?>" target="_blank" download class="link-editar">📦 Baixar Arquivo do Aluno</a></p>
                        <?php endif; ?>

                        <div class="form-resposta">
                            <form action="corrigir_entrega.php" method="POST">
                                <input type="hidden" name="entrega_id" value="<?= $ent['id'] ?>">
                                <input type="hidden" name="atividade_id" value="<?= $atividade['id'] ?>">
                                
                                <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                                    <div style="flex: 1; min-width: 150px;">
                                        <label>Nota (Máx <?= $atividade['valor'] ?>):</label>
                                        <input type="number" step="0.1" max="<?= $atividade['valor'] ?>" min="0" name="nota" value="<?= $ent['nota'] ?? '' ?>" required>
                                    </div>
                                    <div style="flex: 3; min-width: 300px;">
                                        <label>Feedback / Comentários:</label>
                                        <textarea name="feedback" rows="3" placeholder="Escreva o feedback pedagógico..." required><?= e($ent['feedback'] ?? '') ?></textarea>
                                    </div>
                                </div>
                                <button type="submit" class="btn-verde" style="margin-top: 15px; width: auto; padding: 12px 25px;">Salvar Correção</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <?php if(empty($todas_entregas)): ?>
                    <div class="info" style="text-align: left;">Nenhum aluno entregou esta atividade ainda.</div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </div>
</body>
</html>