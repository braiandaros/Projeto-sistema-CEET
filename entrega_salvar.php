<?php
require 'atividades_config.php';
exigir_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // [Melhoria] Filtro e blindagem de tipos
    $atividade_id = filter_input(INPUT_POST, 'atividade_id', FILTER_VALIDATE_INT);
    $aluno_id = $_SESSION['usuario_id'];
    $resposta = trim($_POST['resposta'] ?? '');
    $link = trim($_POST['link_github'] ?? '');
    
    // Se perdeu o ID da atividade ou não escreveu nada na resposta, cancela a ação
    if (!$atividade_id || $resposta === '') {
        header("Location: atividades.php");
        exit;
    }

    // [Melhoria] Validação rigorosa de URL (limpa o campo se não for um link válido)
    if ($link !== '' && !filter_var($link, FILTER_VALIDATE_URL)) {
        $link = ''; 
    }

    // [Melhoria] Evita envio duplicado caso o aluno atualize a página acidentalmente
    $stmt_check = $pdo->prepare("SELECT id FROM entregas_atividades WHERE atividade_id = :atv_id AND aluno_id = :aluno_id");
    $stmt_check->execute(['atv_id' => $atividade_id, 'aluno_id' => $aluno_id]);
    if ($stmt_check->fetch()) {
        header("Location: atividade_ver.php?id=" . $atividade_id);
        exit;
    }

    $arquivo_nome = null;

    // Lógica de Upload Seguro
    if (isset($_FILES['arquivo_entrega']) && $_FILES['arquivo_entrega']['error'] === UPLOAD_ERR_OK) {
        $arquivo = $_FILES['arquivo_entrega'];
        
        // Define as extensões permitidas
        $extensoes_permitidas = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'txt', 'zip', 'rar', 'jpg', 'jpeg', 'png', 'webp'];
        $extensao = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
        
        // Valida o tamanho máximo (10MB) e se a extensão está na lista permitida
        if ($arquivo['size'] <= 10 * 1024 * 1024 && in_array($extensao, $extensoes_permitidas)) {
            $arquivo_nome = uniqid('entrega_') . '.' . $extensao;
            move_uploaded_file($arquivo['tmp_name'], 'uploads/entregas/' . $arquivo_nome);
        }
    }

    // Insere a entrega no banco de dados
    $sql = "INSERT INTO entregas_atividades (atividade_id, aluno_id, resposta, link_github, arquivo_nome) 
            VALUES (:ativ_id, :aluno_id, :resposta, :link, :arquivo)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':ativ_id' => $atividade_id,
        ':aluno_id' => $aluno_id,
        ':resposta' => $resposta,
        ':link' => $link,
        ':arquivo' => $arquivo_nome
    ]);

    header("Location: atividade_ver.php?id=" . $atividade_id);
    exit;

} else {
    // [Melhoria] Bloqueia acesso direto pela URL e joga para a listagem
    header("Location: atividades.php");
    exit;
}
?>