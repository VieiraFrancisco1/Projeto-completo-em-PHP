# Projeto PHP Procedural

Este projeto implementa 5 atividades em PHP usando programação procedural, separando lógica e apresentação, aplicando validação de dados e boas práticas de segurança básicas.

## Como executar

1. Abra um terminal na pasta do projeto.
2. Execute:
   ```bash
   php -S localhost:8000
   ```
3. Acesse no navegador:
   ```
   http://localhost:8000
   ```

## Estrutura de pastas

- `/atividade1` - Sistema de classificação acadêmica.
- `/atividade2` - Formulário com envio via POST e validações.
- `/atividade3` - Sistema de login com sessão, dashboard e logout.
- `/atividade4` - Exemplo de uso de cookies para saudação de usuário.
- `/atividade5` - Mini sistema integrador com cadastro, login, sessão e exibição de dados.

## Funcionalidades

### Atividade 1
- Recebe uma nota de 0 a 10.
- Classifica: Aprovado, Recuperação ou Reprovado.
- Valida entrada do usuário.

### Atividade 2
- Formulário com Nome, Email e Idade.
- Envia dados via POST.
- Valida campos obrigatórios, email e idade.
- Exibe dados formatados.

### Atividade 3
- Login com usuário fixo: `admin` / `1234`.
- Usa `$_SESSION` para manter login.
- Dashboard protegido.
- Logout encerra sessão.

### Atividade 4
- Armazena nome do usuário em cookie por 7 dias.
- Exibe mensagem de boas-vindas se cookie existir.
- Caso contrário, pede nome.

### Atividade 5
- Cadastro de usuário com formulário.
- Login e sessão.
- Validação de dados.
- Exibição de dados do usuário logado.
- Armazena usuários em arquivo JSON.

## Segurança e boas práticas
- Usamos `htmlspecialchars` para escapar saídas.
- Lógica e apresentação estão separadas.
- Validação de entrada em todas as atividades.
