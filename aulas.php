<?php
require 'aulas_config.php';
exigir_login();

$filtro = $_GET['status'] ?? 'todas';
$where = '';
$params = [];

if ($filtro === 'trabalhada' || $filtro === 'a_desenvolver') {
    $where = 'WHERE status = :status';
    $params[':status'] = $filtro;
}

// Organiza pela ordem definida no planejamento
$stmt = $pdo->prepare("SELECT * FROM aulas $where ORDER BY ordem ASC, id ASC");
$stmt->execute($params);
$aulas = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Módulo de Aulas - CEET</title>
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
                <h1>📚 Gestão de Aulas</h1>
                <p>Acompanhe o planejamento e o status da disciplina.</p>
            </div>
            <div class="acoes">
                <a href="index.php" class="btn btn-cinza">&larr; Voltar</a>
                <a href="relatorio_aulas.php" class="btn btn-roxo" target="_blank">📄 Relatório</a>
                <a href="api_aulas.php" class="btn btn-azul" target="_blank">JSON API</a>
                <?php if (($_SESSION['tipo'] ?? '') === 'admin'): ?>
                    <a href="aula_form.php" class="btn btn-verde">+ Nova Aula</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="box" style="margin-bottom: 20px; padding: 15px 25px;">
            <form method="GET" style="display: flex; align-items: center; gap: 15px;">
                <label style="margin: 0; font-size: 15px;">Filtrar por Status:</label>
                <select name="status" onchange="this.form.submit()" style="width: auto; margin: 0; padding: 8px 12px;">
                    <option value="todas" <?= $filtro === 'todas' ? 'selected' : '' ?>>Todas as Aulas</option>
                    <option value="trabalhada" <?= $filtro === 'trabalhada' ? 'selected' : '' ?>>Já Trabalhadas</option>
                    <option value="a_desenvolver" <?= $filtro === 'a_desenvolver' ? 'selected' : '' ?>>A Desenvolver</option>
                </select>
            </form>
        </div>

        <div class="tabela-container" style="margin-top: 0;">
            <table>
                <tr>
                    <th>Ord.</th>
                    <th>Título da Aula</th>
                    <th>Eixo Temático</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
                <?php foreach ($aulas as $a): ?>
                <tr>
                    <td><strong><?= (int)$a['ordem'] ?></strong></td>
                    <td><?= e($a['titulo']) ?></td>
                    <td><?= e($a['eixo']) ?></td>
                    <td>
                        <span class="badge <?= $a['status'] === 'trabalhada' ? 'badge-verde' : 'badge-amarelo' ?>">
                            <?= $a['status'] === 'trabalhada' ? 'Trabalhada' : 'A Desenvolver' ?>
                        </span>
                    </td>
                    <td>
                        <a href="aula_ver.php?id=<?= $a['id'] ?>" class="link-editar">Ver Detalhes</a>
                        <?php if (($_SESSION['tipo'] ?? '') === 'admin'): ?>
                            <a href="aula_form.php?id=<?= $a['id'] ?>" class="link-editar" style="color: #ffc107;">Editar</a>
                            <a href="aula_excluir.php?id=<?= $a['id'] ?>" class="link-excluir" onclick="return confirm('Tem certeza que deseja apagar esta aula permanentemente?')">Excluir</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
            
            <?php if(empty($aulas)): ?>
                <div class="info" style="text-align: left; padding: 20px 0;">
                    Nenhuma aula encontrada para o filtro selecionado.
                </div>
            <?php endif; ?>
        </div>

    </div>
</body>
</html>