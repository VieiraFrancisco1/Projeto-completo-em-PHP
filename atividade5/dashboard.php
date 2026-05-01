<?php
require_once 'functions.php';
require_login();

$user = get_current_user();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Atividade 5 - Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        a { color: #0a57a0; }
        .card { background: #f7f9fb; padding: 16px; border-radius: 8px; }
    </style>
</head>
<body>
    <h1>Atividade 5 - Dashboard</h1>
    <div class="card">
        <p><strong>Nome:</strong> <?php echo escape($user['name']); ?></p>
        <p><strong>Email:</strong> <?php echo escape($user['email']); ?></p>
        <p><strong>Idade:</strong> <?php echo escape($user['age']); ?></p>
    </div>
    <p><a href="logout.php">Logout</a></p>
    <p><a href="../index.php">Voltar ao menu principal</a></p>
</body>
</html>
