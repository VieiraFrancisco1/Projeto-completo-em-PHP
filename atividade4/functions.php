<?php
// Funções de apoio para a Atividade 4

/**
 * Limpa e escapa um valor de entrada.
 */
function sanitize_input($value)
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

/**
 * Define o cookie com o nome do usuário por 7 dias.
 */
function set_user_cookie($name)
{
    setcookie('user_name', $name, time() + 7 * 24 * 60 * 60, '/');
}

/**
 * Retorna o valor do cookie do usuário, se existir.
 */
function get_user_cookie()
{
    if (!empty($_COOKIE['user_name'])) {
        return sanitize_input($_COOKIE['user_name']);
    }

    return '';
}
