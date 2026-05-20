<?php
require_once 'config.php';
exigir_login();

// Busca todas as sugestões, fazendo um JOIN com a tabela de usuários para pegar o nome do autor
$sql = "SELECT s.*, u.nome AS autor 
        FROM sugestoes s 
        JOIN usuarios u ON s.usuario_id = u.id 
        ORDER BY s.id DESC";
$sugestoes = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fórum de Sugestões - CEET</title>
    <link rel="stylesheet" href="style.css?v=<?= time() ?>">
    <script>
        // Verifica se existe um tema guardado. Se não houver, assume o 'dark' como padrão.
        const temaGuardado = localStorage.getItem('temaCEET') || 'dark';
        document.documentElement.setAttribute('data-theme', temaGuardado);
    </script>
</head>
<body>
    <div class="container" style="max-width: 900px;">
        
        <a href="index.php" class="btn btn-cinza" style="margin-bottom: 20px;">&larr; Voltar ao Início</a>
        
        <div class="box">
            <h1 style="margin-bottom: 5px;">💡 Fórum de Sugestões</h1>
            <p style="color: #666; margin-bottom: 20px;">Deixe sua proposta de melhoria para o sistema. Preencha os campos estruturando a sua ideia.</p>
            
            <form action="sugestao_salvar.php" method="POST">
                <label>Problema Identificado</label>
                <textarea name="problema" rows="2" placeholder="O que não está legal ou está faltando?" required></textarea>
                
                <label>Solução Sugerida</label>
                <textarea name="solucao" rows="2" placeholder="Como você resolveria isso no sistema?" required></textarea>
                
                <label>Justificativa</label>
                <textarea name="justificativa" rows="2" placeholder="Por que essa melhoria é importante?" required></textarea>
                
                <label>Prioridade da Demanda</label>
                <select name="prioridade">
                    <option value="baixa">Baixa (Ideia futura/complementar)</option>
                    <option value="media" selected>Média (Proposta útil, sem urgência)</option>
                    <option value="alta">Alta (Problema crítico ou muito relevante)</option>
                </select>
                
                <button type="submit" class="btn-azul" style="margin-top: 15px;">Enviar Sugestão</button>
            </form>
        </div>

        <h2 style="margin: 30px 0 15px 0; color: #2c3e50; border-bottom: 2px solid #f0f0f0; padding-bottom: 10px;">Ideias da Turma</h2>

        <?php foreach ($sugestoes as $sug): 
            // [Melhoria] Lógica limpa para escolher a cor dos badges baseada no status e prioridade
            $classePrio = $sug['prioridade'] === 'alta' ? 'badge-vermelho' : ($sug['prioridade'] === 'media' ? 'badge-amarelo' : 'badge-cinza');
            $classeStatus = $sug['status'] === 'respondida' ? 'badge-verde' : ($sug['status'] === 'em_analise' ? 'badge-amarelo' : 'badge-azul');
        ?>
            <div class="sugestao-card">
                
                <div class="sugestao-header">
                    <div>
                        <strong style="font-size: 16px; color: #0d6efd;">👤 <?= e($sug['autor'] ?? 'Usuário Desconhecido') ?></strong> <br>
                        <small style="color: #888;">Em: <?= date('d/m/Y \à\s H:i', strtotime($sug['criado_em'] ?? 'now')) ?></small>
                    </div>
                    <div style="display: flex; gap: 8px; align-items: flex-start;">
                        <span class="badge <?= $classePrio ?>">Prioridade: <?= ucfirst($sug['prioridade'] ?? 'Indefinida') ?></span>
                        <span class="badge <?= $classeStatus ?>">Status: <?= ucfirst(str_replace('_', ' ', $sug['status'] ?? 'aberta')) ?></span>
                    </div>
                </div>

                <div style="color: #444; line-height: 1.6;">
                    <p><strong>🚨 Problema:</strong> <?= nl2br(e($sug['problema'] ?? '')) ?></p>
                    <p><strong>✅ Solução:</strong> <?= nl2br(e($sug['solucao'] ?? '')) ?></p>
                    <p><strong>📌 Justificativa:</strong> <?= nl2br(e($sug['justificativa'] ?? '')) ?></p>
                </div>

                <?php if (!empty($sug['resposta_professor'])): ?>
                    <div class="resposta-prof">
                        <h4 style="color: #198754; margin: 0 0 8px 0;">👨‍🏫 Resposta do Professor</h4>
                        <p style="margin: 0; color: #333; line-height: 1.5;">
                            <?= nl2br(e($sug['resposta_professor'])) ?>
                        </p>
                    </div>
                <?php endif; ?>

                <?php if (($_SESSION['tipo'] ?? '') === 'admin'): ?>
                    <div class="form-resposta" style="margin-top: 15px;">
                        <form action="sugestao_responder.php" method="POST">
                            <input type="hidden" name="id" value="<?= $sug['id'] ?>">
                            
                            <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                                <div style="flex: 1; min-width: 200px;">
                                    <label style="margin-top:0;">Atualizar Status:</label>
                                    <select name="status" style="margin-bottom: 10px;">
                                        <option value="aberta" <?= ($sug['status'] ?? '') === 'aberta' ? 'selected' : '' ?>>Aberta</option>
                                        <option value="em_analise" <?= ($sug['status'] ?? '') === 'em_analise' ? 'selected' : '' ?>>Em análise</option>
                                        <option value="respondida" <?= ($sug['status'] ?? '') === 'respondida' ? 'selected' : '' ?>>Respondida</option>
                                    </select>
                                </div>
                            </div>
                            
                            <label>Nova Resposta do Professor:</label>
                            <textarea name="resposta_professor" rows="4" placeholder="Digite o feedback sobre a sugestão..."><?= e($sug['resposta_professor'] ?? '') ?></textarea>
                            
                            <button type="submit" class="btn-verde" style="margin-top: 10px; width: auto; padding: 10px 20px;">Salvar Resposta</button>
                        </form>
                    </div>
                <?php endif; ?>

            </div>
        <?php endforeach; ?>

        <?php if (empty($sugestoes)): ?>
            <div class="info" style="text-align: left; padding: 20px; background: #fff; border-radius: 8px; border: 1px solid #e9ecef;">
                Nenhuma sugestão enviada ainda. Seja o primeiro a colaborar!
            </div>
        <?php endif; ?>

    </div>
</body>
</html>