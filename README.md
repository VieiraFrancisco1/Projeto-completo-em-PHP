# Projeto PHP Procedural

Projeto com 5 atividades em PHP procedural, organizado em pastas separadas e com boas práticas de validação, separação de responsabilidades e segurança básica.

## Como executar

1. Abra um terminal na pasta do projeto.
2. Execute o servidor embutido do PHP:
   ```bash
   php -S localhost:8000
   ```
3. Abra no navegador:
   ```
   http://localhost:8000
   ```

## Estrutura de pastas

- `atividade1/` - Sistema de classificação acadêmica.
- `atividade2/` - Formulário com envio via POST e validações.
- `atividade3/` - Sistema de login com sessão, dashboard e logout.
- `atividade4/` - Exemplo de uso de cookies para saudação de usuário.
- `atividade5/` - Mini sistema integrador com cadastro, login, sessão e exibição de dados.

## Funcionalidades

### Atividade 1
- Recebe uma nota de 0 a 10.
- Classifica: Aprovado, Recuperação ou Reprovado.
- Valida entrada do usuário.

### Atividade 2
- Formulário com Nome, Email e Idade.
- Envia dados via POST.
- Valida campos obrigatórios, email e idade numérica.
- Exibe dados formatados na tela.

### Atividade 3
- Login com usuário fixo: `admin` / `1234`.
- Usa `$_SESSION` para manter a sessão.
- `dashboard.php` protegido contra acesso direto.
- `logout.php` encerra a sessão.

### Atividade 4
- Armazena o nome do usuário em cookie por 7 dias.
- Exibe mensagem de boas-vindas quando o cookie existe.
- Caso contrário, apresenta um formulário para informar o nome.

### Atividade 5
- Cadastro de usuário com formulário.
- Login com validação de credenciais.
- Sessão para usuário autenticado.
- Exibição de dados do usuário logado.
- Usuários armazenados em arquivo JSON.

## Boas práticas aplicadas
- Utilização de PHP procedural sem frameworks.
- Separação de lógica e apresentação sempre que possível.
- Uso de `htmlspecialchars` para escapar saída de dados.
- Validação de dados de entrada em todos os scripts.
- Estrutura de pastas organizada por atividade.

## Git

- Repositório inicializado com `git init`.
- Branch principal: `main`.
- Remote: `https://github.com/VieiraFrancisco1/Projeto-completo-em-PHP.git`.
- Arquivo `.gitignore` adicionado para ignorar arquivos de sistema e configurações locais.
