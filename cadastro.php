<?php
require 'config.php';
exigir_login();

if (($_SESSION['tipo'] ?? '') !== 'admin') {
    header('Location: index.php');
    exit;
}

$erro = '';
$nome = '';
$email = '';
$tipo = 'usuario';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mantém os dados preenchidos caso haja erro
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $tipo = $_POST['tipo'] ?? 'usuario';
    $foto_link = trim($_POST['foto_link'] ?? '');
    $foto_final = null;

    if ($nome === '' || $email === '' || $senha === '') {
        $erro = 'Preencha todos os campos obrigatórios.';
    } else {
        // Lógica de Upload da Foto
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $extensao = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            $extensoes_permitidas = ['jpg', 'jpeg', 'png', 'webp'];
            
            // Melhoria de segurança: verificar extensão e tamanho
            if (in_array($extensao, $extensoes_permitidas) && $_FILES['foto']['size'] < 5000000) { // Max 5MB
                $foto_final = uniqid() . '.' . $extensao;
                move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $foto_final);
            } else {
                $erro = 'Formato de imagem inválido ou arquivo muito grande (Máx 5MB).';
            }
        // Se não enviou arquivo, mas preencheu o link
        } elseif ($foto_link !== '') {
            if (filter_var($foto_link, FILTER_VALIDATE_URL)) {
                $foto_final = $foto_link;
            } else {
                $erro = 'O link da imagem fornecido é inválido.';
            }
        }

        if (!$erro) {
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $sql = 'INSERT INTO usuarios (nome, email, senha, tipo, foto) VALUES (:n, :e, :s, :t, :f)';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':n' => $nome,
                ':e' => $email,
                ':s' => $hash,
                ':t' => $tipo,
                ':f' => $foto_final
            ]);
            header('Location: index.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Usuário - CEET</title>
    <link rel="stylesheet" href="style.css?v=<?= time() ?>">
    <script>
        // Verifica se existe um tema guardado. Se não houver, assume o 'dark' como padrão.
        const temaGuardado = localStorage.getItem('temaCEET') || 'dark';
        document.documentElement.setAttribute('data-theme', temaGuardado);
    </script>
</head>
<body class="login-body">
    <div class="box box-large">
        <h1>Novo Usuário</h1>

        <?php if ($erro): ?>
            <div class="erro"><?= e($erro) ?></div> 
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            
            <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; border: 1px dashed #ccc; margin-bottom: 20px;">
                <label style="margin-top:0;">Foto de Perfil (Envie um arquivo):</label>
                <input type="file" name="foto" accept="image/png, image/jpeg, image/webp" style="margin-bottom: 10px;">
                
                <div style="text-align: center; font-size: 12px; color: #888; font-weight: bold; margin: -10px 0 10px 0;">OU</div>
                
                <label>Cole o link de uma imagem da internet:</label>
                <input type="url" name="foto_link" placeholder="https://site.com/imagem.jpg" style="margin-bottom: 0;">
            </div>

            <label>Nome:</label>
            <input type="text" name="nome" value="<?= htmlspecialchars($nome) ?>" required>

            <label>E-mail:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required>

            <label>Senha:</label>
            <input type="password" name="senha" required>

            <label>Tipo de Acesso:</label>
            <select name="tipo">
                <option value="usuario" <?= $tipo === 'usuario' ? 'selected' : '' ?>>Usuário</option>
                <option value="admin" <?= $tipo === 'admin' ? 'selected' : '' ?>>Administrador</option>
            </select>

            <button type="submit" class="btn-azul">Salvar Usuário</button>
            <div class="info" style="margin-top: 15px;">
                <a href="index.php">&larr; Voltar ao Início</a>
            </div>
        </form>
    </div>
</body>
</html>