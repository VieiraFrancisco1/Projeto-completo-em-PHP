<?php
require_once 'functions.php';
require_login();
$user = htmlspecialchars($_SESSION['user'], ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Atividade 3 - Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        a { color: #0a57a0; }
    </style>
</head>
<body>
    <h1>Atividade 3 - Dashboard</h1>
    <p>Olá, <strong><?php echo $user; ?></strong>. Você está logado.</p>
    <p><a href="logout.php">Logout</a></p>
    <p><a href="../index.php">Voltar ao menu principal</a></p>
</body>
</html>
