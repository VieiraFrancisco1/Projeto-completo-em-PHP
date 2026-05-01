<?php
// Funções básicas para a Atividade 1

/**
 * Limpa e escapa um valor recebido do usuário.
 */
function sanitize_input($value)
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

/**
 * Valida se a nota é um número válido entre 0 e 10.
 */
function validate_grade($grade)
{
    if ($grade === '') {
        return 'A nota é obrigatória.';
    }

    if (!is_numeric($grade)) {
        return 'A nota deve ser um número.';
    }

    $grade = floatval($grade);

    if ($grade < 0 || $grade > 10) {
        return 'A nota deve estar entre 0 e 10.';
    }

    return '';
}

/**
 * Retorna a classificação acadêmica a partir da nota.
 */
function get_classification($grade)
{
    $grade = floatval($grade);

    if ($grade >= 7) {
        return 'Aprovado';
    }

    if ($grade >= 5) {
        return 'Recuperação';
    }

    return 'Reprovado';
}
