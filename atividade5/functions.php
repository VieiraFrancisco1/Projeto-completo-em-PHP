<?php
session_start();

const USER_FILE = __DIR__ . '/data/users.json';

/**
 * Limpa e escapa um valor de entrada.
 */
function sanitize_input($value)
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

/**
 * Escapa valores para exibição em HTML.
 */
function escape($value)
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Carrega usuários do arquivo JSON.
 */
function load_users()
{
    if (!file_exists(USER_FILE)) {
        file_put_contents(USER_FILE, json_encode([], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    $json = file_get_contents(USER_FILE);
    $users = json_decode($json, true);

    return is_array($users) ? $users : [];
}

/**
 * Salva a lista de usuários no arquivo JSON.
 */
function save_users(array $users)
{
    file_put_contents(USER_FILE, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

/**
 * Busca um usuário por email.
 */
function find_user_by_email($email)
{
    $users = load_users();

    foreach ($users as $user) {
        if (strcasecmp($user['email'], $email) === 0) {
            return $user;
        }
    }

    return null;
}

/**
 * Adiciona um novo usuário.
 */
function add_user($name, $email, $age, $password)
{
    $users = load_users();
    $users[] = [
        'name' => $name,
        'email' => $email,
        'age' => $age,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
    ];

    save_users($users);
}

/**
 * Valida os dados de registro.
 */
function validate_registration($name, $email, $age, $password, $confirmPassword, &$errors)
{
    $errors = [];

    if ($name === '') {
        $errors['name'] = 'O nome é obrigatório.';
    }

    if ($email === '') {
        $errors['email'] = 'O email é obrigatório.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Insira um email válido.';
    } elseif (find_user_by_email($email)) {
        $errors['email'] = 'Já existe um usuário com este email.';
    }

    if ($age === '') {
        $errors['age'] = 'A idade é obrigatória.';
    } elseif (!ctype_digit($age)) {
        $errors['age'] = 'A idade deve ser um número inteiro.';
    }

    if ($password === '') {
        $errors['password'] = 'A senha é obrigatória.';
    } elseif (strlen($password) < 4) {
        $errors['password'] = 'A senha deve ter pelo menos 4 caracteres.';
    }

    if ($confirmPassword === '') {
        $errors['confirm_password'] = 'A confirmação de senha é obrigatória.';
    } elseif ($password !== $confirmPassword) {
        $errors['confirm_password'] = 'As senhas não coincidem.';
    }

    return empty($errors);
}

/**
 * Valida os dados de login.
 */
function validate_login($email, $password, &$errors)
{
    $errors = [];

    if ($email === '') {
        $errors['email'] = 'O email é obrigatório.';
    }

    if ($password === '') {
        $errors['password'] = 'A senha é obrigatória.';
    }

    if (!empty($errors)) {
        return false;
    }

    $user = find_user_by_email($email);
    if (!$user || !password_verify($password, $user['password_hash'])) {
        $errors['login'] = 'Email ou senha inválidos.';
        return false;
    }

    return true;
}

/**
 * Verifica se há usuário logado.
 */
function is_logged_in()
{
    return !empty($_SESSION['user']);
}

/**
 * Retorna o usuário atual logado.
 */
function get_current_user()
{
    return $_SESSION['user'] ?? null;
}

/**
 * Exige autenticação para acessar páginas restritas.
 */
function require_login()
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Registra o usuário na sessão.
 */
function login_user($user)
{
    $_SESSION['user'] = $user;
}

/**
 * Encerra a sessão atual.
 */
function logout_user()
{
    $_SESSION = [];
    session_destroy();
}
