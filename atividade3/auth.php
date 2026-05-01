<?php
require_once 'functions.php';

const AUTH_USERNAME = 'admin';
const AUTH_PASSWORD = '1234';

/**
 * Verifica se as credenciais estão corretas.
 */
function check_credentials($username, $password)
{
    return $username === AUTH_USERNAME && $password === AUTH_PASSWORD;
}

/**
 * Registra o usuário na sessão.
 */
function login_user($username)
{
    $_SESSION['logged_in'] = true;
    $_SESSION['user'] = $username;
}

/**
 * Encerra a sessão de login.
 */
function logout_user()
{
    $_SESSION = [];
    session_destroy();
}
