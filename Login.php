<?php
require 'config.php';

// Se o usuário já estiver logado, não precisa ver a tela de login novamente
if (usuario_logado()) {
    header('Location: index.php');
    exit;
}

$erro = $_GET['erro'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema CEET</title>
    <link rel="stylesheet" href="style.css?v=<?= time() ?>">
    <script>
        // Verifica se existe um tema guardado. Se não houver, assume o 'dark' como padrão.
        const temaGuardado = localStorage.getItem('temaCEET') || 'dark';
        document.documentElement.setAttribute('data-theme', temaGuardado);
    </script>
</head>
<body class="login-body">

    <div class="box">
        <h1>Login do Sistema</h1>

        <?php if ($erro): ?>
            <div class="erro">
                <?= e($erro) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="valida.php">
            <label style="display: block; font-weight: bold; font-size: 14px; color: #555; margin-bottom: 5px;">E-mail:</label>
            <input type="email" name="email" placeholder="exemplo@ceet.com" required autofocus>
            
            <label style="display: block; font-weight: bold; font-size: 14px; color: #555; margin-bottom: 5px; margin-top: 15px;">Senha:</label>
            <input type="password" name="senha" placeholder="••••••••" required>
            
            <button type="submit" class="btn-azul">Entrar no Sistema</button>
        </form>

        <p class="info">
            Área restrita para alunos e professores do CEET Giuseppe Altoé.
        </p>
    </div>

</body>
</html>