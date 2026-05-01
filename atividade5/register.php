<?php
require_once 'functions.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$name = '';
$email = '';
$age = '';
$password = '';
$confirmPassword = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize_input($_POST['name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $age = sanitize_input($_POST['age'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirmPassword = trim($_POST['confirm_password'] ?? '');

    if (validate_registration($name, $email, $age, $password, $confirmPassword, $errors)) {
        add_user($name, $email, $age, $password);
        header('Location: login.php?registered=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Atividade 5 - Cadastro</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        .field { margin-bottom: 12px; }
        .error { color: #b00020; }
        a { color: #0a57a0; }
        .form-box { max-width: 420px; }
    </style>
</head>
<body>
    <h1>Atividade 5 - Cadastro</h1>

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
        <form method="post" action="register.php">
            <div class="field">
                <label for="name">Nome</label>
                <input type="text" id="name" name="name" value="<?php echo escape($name); ?>" required>
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo escape($email); ?>" required>
            </div>
            <div class="field">
                <label for="age">Idade</label>
                <input type="text" id="age" name="age" value="<?php echo escape($age); ?>" required>
            </div>
            <div class="field">
                <label for="password">Senha</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="field">
                <label for="confirm_password">Confirmar Senha</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
            <button type="submit">Cadastrar</button>
        </form>
    </div>

    <p>Já possui conta? <a href="login.php">Faça login</a>.</p>
    <p><a href="../index.php">Voltar ao menu principal</a></p>
</body>
</html>
