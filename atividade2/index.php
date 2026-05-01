<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Atividade 2 - Formulário com POST</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        .field { margin-bottom: 12px; }
        label { display: block; margin-bottom: 4px; }
        a { color: #0a57a0; }
    </style>
</head>
<body>
    <h1>Atividade 2 - Formulário com POST</h1>
    <p>Preencha o formulário abaixo e envie via POST.</p>
    <form method="post" action="process.php">
        <div class="field">
            <label for="name">Nome</label>
            <input type="text" id="name" name="name" required>
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="field">
            <label for="age">Idade</label>
            <input type="text" id="age" name="age" required>
        </div>
        <button type="submit">Enviar</button>
    </form>
    <p><a href="../index.php">Voltar ao menu principal</a></p>
</body>
</html>
