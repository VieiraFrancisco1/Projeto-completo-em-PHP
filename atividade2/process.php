<?php
require_once 'functions.php';

$name = sanitize_input($_POST['name'] ?? '');
$email = sanitize_input($_POST['email'] ?? '');
$age = sanitize_input($_POST['age'] ?? '');

$errors = [];

$errors['name'] = validate_required($name);
$errors['email'] = validate_email_field($email);
$errors['age'] = validate_age($age);

$hasError = false;
foreach ($errors as $fieldError) {
    if ($fieldError !== '') {
        $hasError = true;
        break;
    }
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Atividade 2 - Resultado do Formulário</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        .error { color: #b00020; }
        .card { background: #f9f9f9; padding: 16px; border-radius: 8px; }
        a { color: #0a57a0; }
    </style>
</head>
<body>
    <h1>Atividade 2 - Resultado do Formulário</h1>

    <?php if ($hasError): ?>
        <div class="error">
            <p>Existem erros no formulário:</p>
            <ul>
                <?php foreach ($errors as $message): ?>
                    <?php if ($message !== ''): ?>
                        <li><?php echo $message; ?></li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php else: ?>
        <div class="card">
            <p><strong>Nome:</strong> <?php echo $name; ?></p>
            <p><strong>Email:</strong> <?php echo $email; ?></p>
            <p><strong>Idade:</strong> <?php echo $age; ?></p>
        </div>
    <?php endif; ?>

    <p><a href="index.php">Voltar ao formulário</a></p>
    <p><a href="../index.php">Voltar ao menu principal</a></p>
</body>
</html>
