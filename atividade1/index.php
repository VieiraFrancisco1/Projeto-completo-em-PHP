<?php
require_once 'functions.php';

$grade = '';
$error = '';
$result = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $grade = sanitize_input($_POST['grade'] ?? '');
    $error = validate_grade($grade);

    if ($error === '') {
        $result = get_classification($grade);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Atividade 1 - Classificação Acadêmica</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        .error { color: #b00020; }
        .success { color: #006400; }
        a { color: #0a57a0; }
    </style>
</head>
<body>
    <h1>Atividade 1 - Sistema de Classificação Acadêmica</h1>
    <p>Informe uma nota de 0 a 10 para receber a classificação.</p>

    <?php if ($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="post" action="index.php">
        <label for="grade">Nota:</label>
        <input type="text" id="grade" name="grade" value="<?php echo $grade; ?>" required>
        <button type="submit">Verificar</button>
    </form>

    <?php if ($result): ?>
        <p class="success">Resultado: <strong><?php echo $result; ?></strong></p>
    <?php endif; ?>

    <p><a href="../index.php">Voltar ao menu principal</a></p>
</body>
</html>
