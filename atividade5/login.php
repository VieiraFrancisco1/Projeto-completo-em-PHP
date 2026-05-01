<?php
require_once 'functions.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$email = '';
$password = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize_input($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (validate_login($email, $password, $errors)) {
        $user = find_user_by_email($email);
        login_user($user);
        header('Location: dashboard.php');
        exit;
    }
}

$registeredMessage = isset($_GET['registered']) ? 'Cadastro realizado com sucesso. Faça login.' : '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Atividade 5 - Login</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        .field { margin-bottom: 12px; }
        .error { color: #b00020; }
        .success { color: #006400; }
        a { color: #0a57a0; }
        .form-box { max-width: 420px; }
    </style>
</head>
<body>
    <h1>Atividade 5 - Login</h1>

    <?php if ($registeredMessage): ?>
        <p class="success"><?php echo $registeredMessage; ?></p>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <ul>
                <?php foreach ($errors as $message): ?>
                    <li><?php echo $message; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="form-box">
        <form method="post" action="login.php">
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo escape($email); ?>" required>
            </div>
            <div class="field">
                <label for="password">Senha</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Entrar</button>
        </form>
    </div>

    <p>Ainda não tem conta? <a href="register.php">Cadastre-se</a>.</p>
    <p><a href="../index.php">Voltar ao menu principal</a></p>
</body>
</html>
