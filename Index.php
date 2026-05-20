<?php
require 'aulas_config.php';
exigir_login();

// Definição de permissões e chaves de identificação
$ehAdmin = ($_SESSION['tipo'] ?? '') === 'admin';
$usuarioId = (int)($_SESSION['usuario_id'] ?? 0);

// ==========================================
// 1. CONSULTAS DOS INDICADORES (Dashboard)
// ==========================================
$totalAulas = (int) $pdo->query("SELECT COUNT(*) FROM aulas")->fetchColumn();
$aulasTrabalhadas = (int) $pdo->query("SELECT COUNT(*) FROM aulas WHERE status = 'trabalhada'")->fetchColumn();
$aulasDesenvolver = (int) $pdo->query("SELECT COUNT(*) FROM aulas WHERE status = 'a_desenvolver'")->fetchColumn();
$totalUsuarios = (int) $pdo->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();

// Cálculo do percentual concluído do curso
$percentualConcluido = 0;
if ($totalAulas > 0) {
    $percentualConcluido = round(($aulasTrabalhadas / $totalAulas) * 100);
}

// ==========================================
// 2. CONSULTA DAS ÚLTIMAS ATUALIZAÇÕES
// ==========================================
$stmtUltimasAulas = $pdo->query("SELECT id, ordem, titulo, eixo, status FROM aulas ORDER BY id DESC LIMIT 5");
$ultimasAulas = $stmtUltimasAulas->fetchAll(PDO::FETCH_ASSOC);

// [Atualização] Consulta de Atendimentos Recentes do Chat (Substitui o fórum antigo)
$sqlChat = "SELECT c.id, c.assunto, c.status,
            a.nome AS nome_aluno,
            p.nome AS nome_professor,
            (SELECT mensagem FROM chat_mensagens m WHERE m.conversa_id = c.id ORDER BY m.criado_em DESC, m.id DESC LIMIT 1) AS ultima_mensagem,
            (SELECT COUNT(*) FROM chat_mensagens m WHERE m.conversa_id = c.id AND m.lida = 0 AND m.remetente_id <> :uid) AS nao_lidas
            FROM chat_conversas c
            INNER JOIN usuarios a ON a.id = c.aluno_id
            LEFT JOIN usuarios p ON p.id = c.professor_id
            WHERE (:uid = c.aluno_id OR :uid = c.professor_id OR :eh_admin = 1)
            ORDER BY c.atualizado_em DESC
            LIMIT 5";

$stmtChat = $pdo->prepare($sqlChat);
$stmtChat->execute([':uid' => $usuarioId, ':eh_admin' => $ehAdmin ? 1 : 0]);
$atendimentos = $stmtChat->fetchAll(PDO::FETCH_ASSOC);

// ==========================================
// 3. CONSULTA DE USUÁRIOS
// ==========================================
$usuarios = $pdo->query('SELECT id, nome, email, tipo, foto FROM usuarios ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema CEET</title>
    <link rel="stylesheet" href="style.css?v=<?= time() ?>">
    <script>
        // Previne o "flicker" de tela carregando o tema imediatamente
        const temaSalvo = localStorage.getItem('temaCEET') || 'dark';
        document.documentElement.setAttribute('data-theme', temaSalvo);
    </script>
</head>
<body>

    <div class="container">
        
        <div class="topo">
            <div>
                <h1><span class="text-gradient">Dashboard CEET</span></h1>
                <p>Olá, <strong><?= e($_SESSION['nome'] ?? 'Usuário') ?></strong>.</p>
            </div>
            <div class="acoes">
                <button id="btn-tema" class="btn btn-cinza" style="font-size: 18px; padding: 10px 15px;" title="Alternar Tema">🌓</button>
                <a href="aulas.php" class="btn btn-azul">📚 Aulas</a>
                <a href="meu_portfolio.php" class="btn btn-verde">🎓 Meu Portfólio</a>
                <a href="atividades.php" class="btn btn-roxo">📝 Atividades</a>
                <a href="chat.php" class="btn btn-amarelo">💬 Chat Online</a>
                
                <?php if ($ehAdmin): ?>
                    <a href="cadastro.php" class="btn btn-verde">+ Novo Usuário</a>
                    <a href="pesquisar.php" class="btn btn-cinza">🔍 Pesquisar</a>
                <?php endif; ?>
                
                <a href="logout.php" class="btn btn-vermelho">Sair</a>
            </div>
        </div>

        <div class="cards-dashboard">
            <div class="card-indicador">
                <span>Total de aulas</span>
                <strong class="c-total"><?= $totalAulas ?></strong>
            </div>
            <div class="card-indicador">
                <span>Já trabalhadas</span>
                <strong class="c-trab"><?= $aulasTrabalhadas ?></strong>
            </div>
            <div class="card-indicador">
                <span>A desenvolver</span>
                <strong class="c-des"><?= $aulasDesenvolver ?></strong>
            </div>
            <div class="card-indicador">
                <span>Conclusão</span>
                <strong class="c-perc"><?= $percentualConcluido ?>%</strong>
            </div>
            <div class="card-indicador">
                <span>Usuários Ativos</span>
                <strong style="color: var(--text-muted);"><?= $totalUsuarios ?></strong>
            </div>
        </div>

        <div class="progresso-box">
            <div class="progresso-info">
                <span>Progresso do Planejamento da Disciplina</span>
                <strong class="c-perc"><?= $percentualConcluido ?>%</strong>
            </div>
            <div class="barra">
                <div class="barra-preenchida" style="width: <?= $percentualConcluido ?>%;"></div>
            </div>
            <small style="color: var(--text-muted); display: block; margin-top: 8px;">O progresso avança automaticamente conforme o status das aulas é alterado para "Trabalhada".</small>
        </div>

        <div class="listas-dashboard">
            
            <div class="lista-box">
                <h3>📚 Últimas Aulas Atualizadas</h3>
                <?php if (count($ultimasAulas) > 0): ?>
                    <?php foreach ($ultimasAulas as $aula): ?>
                        <div class="lista-item">
                            <div>
                                <strong>Aula <?= (int)$aula['ordem'] ?>:</strong> <?= e($aula['titulo'] ?? '') ?>
                            </div>
                            <span class="badge <?= $aula['status'] === 'trabalhada' ? 'badge-verde' : 'badge-amarelo' ?>">
                                <?= $aula['status'] === 'trabalhada' ? 'Trabalhada' : 'A Desenvolver' ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color: var(--text-muted); margin: 0;">Nenhuma aula cadastrada ainda.</p>
                <?php endif; ?>
            </div>

            <div class="lista-box">
                <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-color); padding-bottom: 15px; margin-bottom: 15px;">
                    <h3 style="border: none; padding: 0; margin: 0;">💬 Chamados de Atendimento</h3>
                    <?php if (!$ehAdmin): ?>
                        <a href="chat.php" class="btn btn-azul" style="padding: 5px 10px; font-size: 12px;">+ Novo Chamado</a>
                    <?php endif; ?>
                </div>

                <?php if (count($atendimentos) > 0): ?>
                    <?php foreach ($atendimentos as $at): 
                        $statusCor = 'badge-azul';
                        if ($at['status'] === 'em_atendimento') $statusCor = 'badge-verde';
                        if ($at['status'] === 'encerrada') $statusCor = 'badge-cinza';
                    ?>
                        <div class="lista-item" style="display: block; text-decoration: none; position: relative;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                                <a href="chat.php?id=<?= $at['id'] ?>" style="color: var(--neon-blue); font-weight: bold; text-decoration: none; font-size: 15px;">
                                    <?= e($at['assunto']) ?>
                                </a>
                                <span class="badge <?= $statusCor ?>"><?= ucfirst(str_replace('_', ' ', $at['status'])) ?></span>
                            </div>
                            
                            <small style="color: var(--text-muted); display: block; margin-bottom: 5px;">
                                <?= $ehAdmin ? 'Aluno: ' . e($at['nome_aluno']) : 'Prof: ' . ($at['nome_professor'] ? e($at['nome_professor']) : 'Aguardando...') ?>
                            </small>

                            <p style="margin: 0; font-size: 13px; color: var(--text-main); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; padding-right: 30px;">
                                <?= $at['ultima_mensagem'] ? '<i>"'.e($at['ultima_mensagem']).'"</i>' : 'Nenhuma mensagem disponível.' ?>
                            </p>

                            <?php if ($at['nao_lidas'] > 0): ?>
                                <span style="position: absolute; right: 0; bottom: 15px; background: var(--neon-pink); color: #fff; font-size: 11px; font-weight: bold; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                                    <?= $at['nao_lidas'] ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color: var(--text-muted); text-align: center; padding: 20px 0;">Nenhum chamado pendente ou aberto.</p>
                <?php endif; ?>
            </div>

        </div>

        <div class="tabela-container">
            <h3 style="margin-top: 0; margin-bottom: 15px;">👥 Gerenciamento de Usuários</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th style="width: 80px; text-align: center;">Foto</th> 
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Tipo</th>
                        <?php if ($ehAdmin): ?><th>Ações</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $u): 
                        if (!empty($u['foto'])) {
                            $caminho_foto = filter_var($u['foto'], FILTER_VALIDATE_URL) ? $u['foto'] : 'uploads/' . $u['foto'];
                        } else {
                            $caminho_foto = 'https://ui-avatars.com/api/?name=' . urlencode($u['nome'] ?? 'U') . '&background=random&color=fff';
                        }
                    ?>
                    <tr>
                        <td><strong><?= (int) $u['id'] ?></strong></td>
                        <td style="text-align: center;">
                            <img src="<?= e($caminho_foto) ?>" alt="Foto de Perfil" class="foto-perfil" style="margin: 0 auto;">
                        </td>
                        <td><?= e($u['nome'] ?? '') ?></td>
                        <td><?= e($u['email'] ?? '') ?></td>
                        <td>
                            <span class="badge <?= ($u['tipo'] ?? '') === 'admin' ? 'badge-roxo' : 'badge-cinza' ?>">
                                <?= ucfirst(e($u['tipo'] ?? 'usuario')) ?>
                            </span>
                        </td>
                        
                        <?php if ($ehAdmin): ?>
                        <td>
                            <a href="editar.php?id=<?= (int) $u['id'] ?>" class="link-editar">Editar</a>
                            <?php if ((int) $u['id'] !== $usuarioId): ?>
                                <a href="excluir.php?id=<?= (int) $u['id'] ?>" class="link-excluir" onclick="return confirm('Excluir este usuário permanentemente?')">Excluir</a>
                            <?php endif; ?>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>
    
    <script>
        const btnTema = document.getElementById('btn-tema');
        const html = document.documentElement;

        btnTema.addEventListener('click', () => {
            const temaAtual = html.getAttribute('data-theme');
            const novoTema = temaAtual === 'light' ? 'dark' : 'light';
            
            html.setAttribute('data-theme', novoTema);
            localStorage.setItem('temaCEET', novoTema);
        });
    </script>

</body>
</html>