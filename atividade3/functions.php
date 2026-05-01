<?php
// Funções auxiliares da Atividade 3
session_start();

/**
 * Escapa uma string antes de exibir em HTML.
 */
function escape($value)
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Verifica se o usuário está logado.
 */
function is_logged_in()
{
    return !empty($_SESSION['logged_in']);
}

/**
 * Redireciona para a página de login caso não esteja autenticado.
 */
function require_login()
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}
