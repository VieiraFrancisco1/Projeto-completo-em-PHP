<?php
require_once 'auth.php';

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = htmlspecialchars(trim($_POST['username'] ?? ''), ENT_QUOTES, 'UTF-8');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Usuário e senha são obrigatórios.';
    } elseif (check_credentials($username, $password)) {
        login_user($username);
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Usuário ou senha inválidos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Atividade 3 - Login</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        .error { color: #b00020; }
        .field { margin-bottom: 12px; }
        label { display: block; margin-bottom: 4px; }
        a { color: #0a57a0; }
    </style>
</head>
<body>
    <h1>Atividade 3 - Login</h1>
    <?php if ($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>
    <form method="post" action="login.php">
        <div class="field">
            <label for="username">Usuário</label>
            <input type="text" id="username" name="username" value="<?php echo $username; ?>" required>
        </div>
        <div class="field">
            <label for="password">Senha</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit">Entrar</button>
    </form>
    <p>Use <strong>admin</strong> / <strong>1234</strong></p>
    <p><a href="../index.php">Voltar ao menu principal</a></p>
</body>
</html>
