<?php
require_once 'chat_config.php';
exigir_login();

$ehAdmin = chat_eh_admin();
$usuarioId = (int)$_SESSION['usuario_id'];
$conversaId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$conversa = null;

// Se passou um ID, busca os dados do atendimento
if ($conversaId) {
    $stmt = $pdo->prepare("
        SELECT c.*, a.nome AS nome_aluno, p.nome AS nome_professor
        FROM chat_conversas c
        INNER JOIN usuarios a ON a.id = c.aluno_id
        LEFT JOIN usuarios p ON p.id = c.professor_id
        WHERE c.id = :id
    ");
    $stmt->execute([':id' => $conversaId]);
    $conversa = $stmt->fetch(PDO::FETCH_ASSOC);

    // Proteção: se a conversa não existir, ou se for de outro aluno e não for admin
    if (!$conversa || (!$ehAdmin && $conversa['aluno_id'] != $usuarioId)) {
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atendimento Online - CEET</title>
    <link rel="stylesheet" href="style.css?v=<?= time() ?>">
    <script>
        const temaGuardado = localStorage.getItem('temaCEET') || 'dark';
        document.documentElement.setAttribute('data-theme', temaGuardado);
    </script>
    <style>
        .chat-box { background: var(--bg-card); border-radius: 16px; border: 1px solid var(--border-color); overflow: hidden; display: flex; flex-direction: column; height: 70vh; min-height: 500px; }
        .chat-header { background: var(--bg-input); padding: 15px 20px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
        .chat-mensagens { flex: 1; padding: 20px; overflow-y: auto; display: flex; flex-direction: column; gap: 15px; background: var(--bg-body); }
        .balao { max-width: 75%; padding: 12px 18px; border-radius: 16px; position: relative; font-size: 14px; line-height: 1.4; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        
        /* Bolha de quem enviou (Minha) */
        .minha-msg { align-self: flex-end; background: linear-gradient(135deg, var(--neon-purple), var(--neon-pink)); color: #fff; border-bottom-right-radius: 4px; }
        .minha-msg small { color: rgba(255,255,255,0.7); display: block; text-align: right; margin-top: 5px; font-size: 11px; }
        
        /* Bolha da outra pessoa */
        .outra-msg { align-self: flex-start; background: var(--bg-card); border: 1px solid var(--border-color); color: var(--text-main); border-bottom-left-radius: 4px; }
        .outra-msg small { color: var(--text-muted); display: block; margin-top: 5px; font-size: 11px; }
        .outra-msg strong { color: var(--neon-blue); display: block; margin-bottom: 5px; font-size: 12px; }

        form.chat-form { 
            padding: 15px 20px; 
            background: var(--bg-card); 
            border-top: 1px solid var(--border-color); 
            display: flex; 
            gap: 15px; 
            align-items: center; 
        }

        form.chat-form input[type="text"] { 
            flex: 1; 
            margin: 0 !important; 
            height: 50px;
        }

        form.chat-form button[type="submit"] { 
            width: auto !important; 
            margin: 0 !important; 
            padding: 0 30px !important; 
            height: 50px;
            flex-shrink: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        
        <div class="topo">
            <div>
                <h1>💬 Central de Atendimento</h1>
                <p>Suporte e dúvidas direto com o professor.</p>
            </div>
            <div class="acoes">
                <a href="index.php" class="btn btn-cinza">&larr; Voltar ao Dashboard</a>
                <button id="btn-tema" class="btn btn-cinza" title="Alternar Tema">🌓</button>
            </div>
        </div>

        <?php if (!$conversaId && !$ehAdmin): ?>
            <div class="box box-large">
                <h2 style="margin-top: 0;">Abrir novo chamado</h2>
                <form action="chat_enviar.php" method="POST">
                    <label>Assunto do atendimento:</label>
                    <input type="text" name="assunto" placeholder="Ex: Dúvida sobre a Atividade 3" required>
                    
                    <label>Sua mensagem inicial:</label>
                    <textarea name="mensagem" rows="4" placeholder="Descreva sua dúvida com detalhes..." required></textarea>
                    
                    <button type="submit">Iniciar Atendimento 🚀</button>
                </form>
            </div>

        <?php elseif (!$conversaId && $ehAdmin): ?>
            <div class="info">Selecione um atendimento no Dashboard para responder.</div>

        <?php elseif ($conversaId): ?>
            <div class="chat-box">
                <div class="chat-header">
                    <div>
                        <strong style="font-size: 16px;"><?= e($conversa['assunto']) ?></strong><br>
                        <small style="color: var(--text-muted);">
                            Aluno: <?= e($conversa['nome_aluno']) ?> | 
                            Professor: <?= $conversa['nome_professor'] ? e($conversa['nome_professor']) : '<i>Aguardando...</i>' ?>
                        </small>
                    </div>
                    <div>
                        <?php 
                            $statusCor = 'badge-azul';
                            if ($conversa['status'] === 'em_atendimento') $statusCor = 'badge-verde';
                            if ($conversa['status'] === 'encerrada') $statusCor = 'badge-cinza';
                        ?>
                        <span class="badge <?= $statusCor ?>" style="margin-right: 10px;">
                            <?= ucfirst(str_replace('_', ' ', $conversa['status'])) ?>
                        </span>

                        <?php if ($ehAdmin && $conversa['status'] === 'aberta'): ?>
                            <a href="chat_status.php?acao=assumir&id=<?= $conversaId ?>" class="btn btn-azul" style="padding: 6px 12px; font-size: 12px;">Assumir Chat</a>
                        <?php elseif ($ehAdmin && $conversa['status'] === 'em_atendimento'): ?>
                            <a href="chat_status.php?acao=encerrar&id=<?= $conversaId ?>" class="btn btn-vermelho" style="padding: 6px 12px; font-size: 12px;">Encerrar</a>
                        <?php elseif (!$ehAdmin && $conversa['status'] === 'encerrada'): ?>
                            <a href="chat_status.php?acao=reabrir&id=<?= $conversaId ?>" class="btn btn-amarelo" style="padding: 6px 12px; font-size: 12px;">Reabrir Chat</a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="chat-mensagens" id="area-mensagens">
                    <div style="text-align: center; color: var(--text-muted); padding: 20px;">Carregando mensagens...</div>
                </div>

                <?php if ($conversa['status'] !== 'encerrada'): ?>
                    <form action="chat_enviar.php" method="POST" class="chat-form" id="form-msg">
                        <input type="hidden" name="conversa_id" value="<?= $conversaId ?>">
                        <input type="text" name="mensagem" placeholder="Digite sua mensagem..." required autocomplete="off">
                        <button type="submit">Enviar ➔</button>
                    </form>
                <?php else: ?>
                    <div style="padding: 15px; text-align: center; color: var(--text-muted); background: var(--bg-input);">
                        Este atendimento foi encerrado.
                    </div>
                <?php endif; ?>
            </div>
            
            <script>
                const areaMensagens = document.getElementById('area-mensagens');
                const meuUsuarioId = <?= $usuarioId ?>;
                const conversaId = <?= $conversaId ?>;
                let autoScroll = true;

                // Detecta se o usuário rolou para cima (para não forçar a rolagem pra baixo)
                areaMensagens.addEventListener('scroll', () => {
                    autoScroll = (areaMensagens.scrollTop + areaMensagens.clientHeight >= areaMensagens.scrollHeight - 20);
                });

                async function carregarMensagens() {
                    try {
                        const resposta = await fetch(`chat_buscar.php?id=${conversaId}`);
                        const dados = await resposta.json();
                        
                        if (dados.sucesso) {
                            areaMensagens.innerHTML = '';
                            
                            if (dados.mensagens.length === 0) {
                                areaMensagens.innerHTML = '<div style="text-align: center; color: var(--text-muted); padding: 20px;">Nenhuma mensagem ainda.</div>';
                                return;
                            }

                            dados.mensagens.forEach(msg => {
                                const ehMinha = (msg.remetente_id == meuUsuarioId);
                                const div = document.createElement('div');
                                div.className = `balao ${ehMinha ? 'minha-msg' : 'outra-msg'}`;
                                
                                const dataFormatada = new Date(msg.criado_em).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                                
                                div.innerHTML = `
                                    ${!ehMinha ? `<strong>${msg.nome_remetente}</strong>` : ''}
                                    ${msg.mensagem}
                                    <small>${dataFormatada} ${ehMinha && msg.lida == 1 ? '✓✓' : (ehMinha ? '✓' : '')}</small>
                                `;
                                areaMensagens.appendChild(div);
                            });

                            if (autoScroll) {
                                areaMensagens.scrollTop = areaMensagens.scrollHeight;
                            }
                        }
                    } catch (e) {
                        console.error('Erro ao buscar chat:', e);
                    }
                }

                // Carrega logo ao abrir e atualiza a cada 3 segundos
                carregarMensagens();
                setInterval(carregarMensagens, 3000);
            </script>
        <?php endif; ?>
    </div>

    <script>
        // Tema dinâmico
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

        // Ping de Presença Online a cada 10 segundos [cite: 251, 263]
        setInterval(() => fetch('chat_ping.php'), 10000);
    </script>
</body>
</html>