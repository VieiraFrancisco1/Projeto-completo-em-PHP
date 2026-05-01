<?php
// Funções de validação para a Atividade 2

/**
 * Limpa e escapa um valor recebido do usuário.
 */
function sanitize_input($value)
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

/**
 * Verifica se um campo obrigatório foi preenchido.
 */
function validate_required($value)
{
    return $value === '' ? 'Este campo é obrigatório.' : '';
}

/**
 * Valida se o email informado é válido.
 */
function validate_email_field($email)
{
    if ($email === '') {
        return 'O email é obrigatório.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Insira um email válido.';
    }

    return '';
}

/**
 * Valida se a idade é um número válido.
 */
function validate_age($age)
{
    if ($age === '') {
        return 'A idade é obrigatória.';
    }

    if (!ctype_digit($age)) {
        return 'A idade deve ser um número inteiro.';
    }

    return '';
}
