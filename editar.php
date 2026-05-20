<?php
require 'config.php';
exigir_admin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

$erro = '';
$stmt = $pdo->prepare('SELECT * FROM usuarios WHERE id = :id');
$stmt->execute([':id' => $id]);
$usuario = $stmt->fetch();

if (!$usuario) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $tipo = $_POST['tipo'] ?? 'usuario';
    $nova_senha = $_POST['senha'] ?? '';
    
    $foto_link = trim($_POST['foto_link'] ?? '');
    $foto_atual = $usuario['foto'] ?? null;
    $foto_final = $foto_atual; // Por padrão, mantém o que está no banco

    if ($nome === '' || $email === '') {
        $erro = 'Nome e e-mail são obrigatórios.';
    } else {
        // Prioridade 1: Upload de novo arquivo local
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $extensao = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            $extensoes_permitidas = ['jpg', 'jpeg', 'png', 'webp'];
            
            // Verifica extensão e tamanho (Máx 5MB)
            if (in_array($extensao, $extensoes_permitidas) && $_FILES['foto']['size'] < 5000000) {
                // Apaga o arquivo antigo se existir e não for um link
                if (!empty($foto_atual) && !filter_var($foto_atual, FILTER_VALIDATE_URL) && file_exists('uploads/' . $foto_atual)) {
                    unlink('uploads/' . $foto_atual);
                }
                $foto_final = uniqid() . '.' . $extensao;
                move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $foto_final);
            } else {
                $erro = 'Formato de imagem inválido ou arquivo maior que 5MB.';
            }
        // Prioridade 2: Colou um Link novo
        } elseif ($foto_link !== '' && $foto_link !== $foto_atual) {
            if (filter_var($foto_link, FILTER_VALIDATE_URL)) {
                // Como vai usar link agora, apaga a foto local antiga para não acumular lixo no servidor
                if (!empty($foto_atual) && !filter_var($foto_atual, FILTER_VALIDATE_URL) && file_exists('uploads/' . $foto_atual)) {
                    unlink('uploads/' . $foto_atual);
                }
                $foto_final = $foto_link;
            } else {
                $erro = 'O link fornecido é inválido.';
            }
        }

        if (!$erro) {
            try {
                if ($nova_senha !== '') {
                    $senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
                    $sql = 'UPDATE usuarios SET nome = :nome, email = :email, tipo = :tipo, senha = :senha, foto = :foto WHERE id = :id';
                    $params = [':nome' => $nome, ':email' => $email, ':tipo' => $tipo, ':senha' => $senha_hash, ':foto' => $foto_final, ':id' => $id];
                } else {
                    $sql = 'UPDATE usuarios SET nome = :nome, email = :email, tipo = :tipo, foto = :foto WHERE id = :id';
                    $params = [':nome' => $nome, ':email' => $email, ':tipo' => $tipo, ':foto' => $foto_final, ':id' => $id];
                }
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                
                // Atualiza a sessão se o admin estiver editando a si mesmo
                if ($id === (int) $_SESSION['usuario_id']) {
                    $_SESSION['nome'] = $nome;
                    $_SESSION['email'] = $email;
                    $_SESSION['tipo'] = $tipo;
                    $_SESSION['foto'] = $foto_final;
                }

                header('Location: index.php');
                exit;

            } catch (PDOException $e) {
                if ($e->getCode() == 23000) { 
                    $erro = 'Este e-mail já está sendo usado por outro usuário.';
                } else {
                    $erro = 'Erro ao atualizar o banco de dados.';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuário - Sistema CEET</title>
    <link rel="stylesheet" href="style.css?v=<?= time() ?>">
    <style>
        /* Estilos específicos muito pequenos ficam aqui, o grosso vai para o style.css */
        .bloco-foto { background: #f8f9fa; padding: 15px; border-radius: 8px; border: 1px dashed #ccc; margin: 15px 0; }
        .ou-divisor { text-align: center; font-size: 12px; color: #888; font-weight: bold; margin: -5px 0 10px 0; }
    </style>
    <script>
        // Verifica se existe um tema guardado. Se não houver, assume o 'dark' como padrão.
        const temaGuardado = localStorage.getItem('temaCEET') || 'dark';
        document.documentElement.setAttribute('data-theme', temaGuardado);
    </script>
</head>
<body class="login-body">
    <div class="box box-large">
        <h1 style="text-align: left; margin-bottom: 20px;">Editar Usuário</h1>

        <?php if ($erro): ?>
            <div class="erro"><?= e($erro) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            
            <div style="text-align: center; margin-bottom: 20px;">
                <?php 
                    if (!empty($usuario['foto'])) {
                        $caminho = filter_var($usuario['foto'], FILTER_VALIDATE_URL) ? $usuario['foto'] : 'uploads/' . $usuario['foto'];
                    } else {
                        $caminho = 'https://ui-avatars.com/api/?name=' . urlencode($usuario['nome']) . '&background=random&color=fff';
                    }
                ?>
                <img src="<?= e($caminho) ?>" style="width: 110px; height: 110px; border-radius: 50%; object-fit: cover; border: 3px solid #0d6efd; padding: 2px;">
            </div>

            <div class="bloco-foto">
                <label>Trocar Foto (Envie um arquivo local):</label>
                <input type="file" name="foto" accept="image/png, image/jpeg, image/webp">
                
                <div class="ou-divisor">OU</div>

                <label>Cole um novo link da internet:</label>
                <input type="url" name="foto_link" placeholder="https://site.com/imagem.jpg" value="<?= filter_var($usuario['foto'] ?? '', FILTER_VALIDATE_URL) ? e($usuario['foto']) : '' ?>">
            </div>

            <label>Nome Completo:</label>
            <input type="text" name="nome" value="<?= e($usuario['nome']) ?>" required>

            <label>E-mail (Login):</label>
            <input type="email" name="email" value="<?= e($usuario['email']) ?>" required>

            <label>Tipo de Acesso:</label>
            <select name="tipo">
                <option value="usuario" <?= $usuario['tipo'] === 'usuario' ? 'selected' : '' ?>>Usuário Comum</option>
                <option value="admin" <?= $usuario['tipo'] === 'admin' ? 'selected' : '' ?>>Administrador</option>
            </select>

            <label>Nova Senha (deixe em branco para manter a atual):</label>
            <input type="password" name="senha" placeholder="Digite apenas se for trocar...">

            <button type="submit" class="btn-azul">Salvar Alterações</button>
        </form>

        <div class="info">
            <a href="index.php">&larr; Cancelar e voltar ao painel</a>
        </div>
    </div>
</body>
</html>