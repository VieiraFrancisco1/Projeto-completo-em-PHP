<?php
require_once 'functions.php';

$userName = get_user_cookie();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Atividade 4 - Cookies</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        a { color: #0a57a0; }
        .success { color: #006400; }
    </style>
</head>
<body>
    <h1>Atividade 4 - Cookies</h1>

    <?php if ($userName): ?>
        <p class="success">Bem-vindo de volta, <strong><?php echo $userName; ?></strong>!</p>
        <p>Seu nome está salvo em um cookie que dura 7 dias.</p>
    <?php else: ?>
        <p>Informe seu nome para salvar no cookie.</p>
        <form method="post" action="process.php">
            <label for="name">Nome:</label>
            <input type="text" id="name" name="name" required>
            <button type="submit">Salvar</button>
        </form>
    <?php endif; ?>

    <p><a href="../index.php">Voltar ao menu principal</a></p>
</body>
</html>
