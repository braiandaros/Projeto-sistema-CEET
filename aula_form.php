<?php
require 'aulas_config.php';
exigir_admin(); // Segurança: Apenas admin pode acessar esta tela

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$editando = (bool)$id;
$aula = [
    'ordem' => 0, 'titulo' => '', 'eixo' => '', 'status' => 'a_desenvolver', 
    'carga_horaria' => 2, 'objetivo' => '', 'conteudo' => '', 
    'atividade_pratica' => '', 'entrega' => '', 'criterio' => ''
];

if ($editando) {
    $stmt = $pdo->prepare('SELECT * FROM aulas WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $aula = $stmt->fetch() ?: $aula;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados = [
        'ordem' => (int)$_POST['ordem'],
        'titulo' => trim($_POST['titulo']),
        'eixo' => trim($_POST['eixo']),
        'status' => $_POST['status'],
        'carga_horaria' => (int)$_POST['carga_horaria'],
        'objetivo' => trim($_POST['objetivo']),
        'conteudo' => trim($_POST['conteudo']),
        'atividade_pratica' => trim($_POST['atividade_pratica']),
        'entrega' => trim($_POST['entrega']),
        'criterio' => trim($_POST['criterio'])
    ];

    if ($editando) {
        $dados['id'] = $id;
        $sql = "UPDATE aulas SET ordem=:ordem, titulo=:titulo, eixo=:eixo, status=:status, carga_horaria=:carga_horaria, objetivo=:objetivo, conteudo=:conteudo, atividade_pratica=:atividade_pratica, entrega=:entrega, criterio=:criterio WHERE id=:id";
    } else {
        $sql = "INSERT INTO aulas (ordem, titulo, eixo, status, carga_horaria, objetivo, conteudo, atividade_pratica, entrega, criterio) VALUES (:ordem, :titulo, :eixo, :status, :carga_horaria, :objetivo, :conteudo, :atividade_pratica, :entrega, :criterio)";
    }
    
    $pdo->prepare($sql)->execute($dados);
    header('Location: aulas.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $editando ? 'Editar' : 'Nova' ?> Aula - CEET</title>
    <link rel="stylesheet" href="style.css?v=<?= time() ?>">
    <script>
        // Verifica se existe um tema guardado. Se não houver, assume o 'dark' como padrão.
        const temaGuardado = localStorage.getItem('temaCEET') || 'dark';
        document.documentElement.setAttribute('data-theme', temaGuardado);
    </script>
</head>
<body>
    <div class="container">
        <div class="box box-large">
            <h1 style="text-align: left; border-bottom: 2px solid #f0f0f0; padding-bottom: 15px; margin-bottom: 20px;">
                <?= $editando ? '✏️ Editar Aula' : '📝 Cadastrar Nova Aula' ?>
            </h1>

            <form method="POST">
                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <div style="flex: 1; min-width: 120px;">
                        <label>Ordem na Trilha:</label>
                        <input type="number" name="ordem" value="<?= (int)($aula['ordem'] ?? 0) ?>" required>
                    </div>
                    <div style="flex: 1; min-width: 150px;">
                        <label>Carga Horária (h):</label>
                        <input type="number" name="carga_horaria" value="<?= (int)($aula['carga_horaria'] ?? 2) ?>" required>
                    </div>
                    <div style="flex: 2; min-width: 200px;">
                        <label>Status da Aula:</label>
                        <select name="status">
                            <option value="a_desenvolver" <?= ($aula['status'] ?? '') === 'a_desenvolver' ? 'selected' : '' ?>>A Desenvolver</option>
                            <option value="trabalhada" <?= ($aula['status'] ?? '') === 'trabalhada' ? 'selected' : '' ?>>Trabalhada</option>
                        </select>
                    </div>
                </div>

                <label>Título da Aula:</label>
                <input type="text" name="titulo" value="<?= e($aula['titulo'] ?? '') ?>" placeholder="Ex: Introdução ao PHP e Variáveis" required>

                <label>Eixo Temático:</label>
                <input type="text" name="eixo" value="<?= e($aula['eixo'] ?? '') ?>" placeholder="Ex: Back-end / Banco de Dados" required>

                <label>Objetivo da Aula:</label>
                <textarea name="objetivo" rows="3" placeholder="O que o aluno deve aprender nesta aula?" required><?= e($aula['objetivo'] ?? '') ?></textarea>

                <label>Conteúdo Abordado:</label>
                <textarea name="conteudo" rows="4" placeholder="Detalhe os tópicos que serão explicados..."><?= e($aula['conteudo'] ?? '') ?></textarea>

                <label>Atividade Prática:</label>
                <textarea name="atividade_pratica" rows="3" placeholder="Descreva o exercício que será feito em sala..."><?= e($aula['atividade_pratica'] ?? '') ?></textarea>

                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <div style="flex: 1; min-width: 250px;">
                        <label>Entrega Esperada:</label>
                        <input type="text" name="entrega" value="<?= e($aula['entrega'] ?? '') ?>" placeholder="Ex: Arquivo .php ou link do GitHub">
                    </div>
                    <div style="flex: 1; min-width: 250px;">
                        <label>Critério de Avaliação:</label>
                        <input type="text" name="criterio" value="<?= e($aula['criterio'] ?? '') ?>" placeholder="Ex: Lógica correta e uso de PDO">
                    </div>
                </div>

                <button type="submit" class="btn-verde"><?= $editando ? 'Atualizar Dados da Aula' : 'Salvar Planejamento' ?></button>
                
                <div class="info">
                    <a href="aulas.php">&larr; Cancelar e voltar para a lista</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>