<?php
require 'atividades_config.php';
exigir_admin();

// [Melhoria] Busca as aulas cadastradas para o professor poder vincular a atividade
$aulas = $pdo->query("SELECT id, ordem, titulo FROM aulas ORDER BY ordem ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    
    // Tratamento para evitar erros no banco caso o professor deixe a data vazia
    $data_entrega = !empty($_POST['data_entrega']) ? $_POST['data_entrega'] : null; 
    
    $valor = (float)($_POST['valor'] ?? 10.00);
    $aula_id = !empty($_POST['aula_id']) ? (int)$_POST['aula_id'] : null;

    if ($titulo && $descricao) {
        $sql = "INSERT INTO atividades (aula_id, titulo, descricao, data_entrega, valor, status, criado_por) 
                VALUES (:aula_id, :titulo, :descricao, :data_entrega, :valor, 'aberta', :criado_por)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':aula_id' => $aula_id,
            ':titulo' => $titulo,
            ':descricao' => $descricao,
            ':data_entrega' => $data_entrega,
            ':valor' => $valor,
            ':criado_por' => $_SESSION['usuario_id']
        ]);
        header('Location: atividades.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Atividade</title>
    <link rel="stylesheet" href="style.css?v=<?= time() ?>">
    <script>
        // Verifica se existe um tema guardado. Se não houver, assume o 'dark' como padrão.
        const temaGuardado = localStorage.getItem('temaCEET') || 'dark';
        document.documentElement.setAttribute('data-theme', temaGuardado);
    </script>
</head>
<body class="login-body"> <div class="box box-large"> <h1 style="text-align: left; margin-bottom: 5px;">Nova Atividade</h1>
        <p style="color: #6c757d; margin-bottom: 20px;">Preencha os dados abaixo para publicar uma avaliação.</p>
        
        <form method="POST">
            <label>Título da Atividade:</label>
            <input type="text" name="titulo" placeholder="Ex: Projeto Prático de PHP..." required>

            <label>Aula Relacionada (Opcional):</label>
            <select name="aula_id">
                <option value="">Nenhuma aula específica</option>
                <?php foreach ($aulas as $aula): ?>
                    <option value="<?= $aula['id'] ?>">Aula <?= $aula['ordem'] ?>: <?= e($aula['titulo']) ?></option>
                <?php endforeach; ?>
            </select>

            <label>Descrição e Orientações:</label>
            <textarea name="descricao" rows="5" placeholder="Descreva detalhadamente o que o aluno deve fazer e como deve entregar..." required></textarea>

            <div style="display: flex; gap: 15px;">
                <div style="flex: 1;">
                    <label>Data de Entrega:</label>
                    <input type="date" name="data_entrega">
                </div>
                <div style="flex: 1;">
                    <label>Valor (Pontos):</label>
                    <input type="number" step="0.1" min="0" name="valor" value="10.0" required>
                </div>
            </div>

            <button type="submit">Salvar Atividade</button>
            
            <div class="info" style="margin-top: 15px;">
                <a href="atividades.php">&larr; Cancelar e voltar para lista</a>
            </div>
        </form>
    </div>

</body>
</html>