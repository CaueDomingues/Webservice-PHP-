<?php
// functions.php

function limpa_texto($str) {
    return trim(filter_var($str, FILTER_SANITIZE_STRING, FILTER_FLAG_NO_ENCODE_QUOTES));
}

function valida_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function formata_cpf($cpf) {
    // Remove tudo que não é número
    return preg_replace('/\D/', '', $cpf);
}

function cpf_valido($cpf) {
    // Validação básica do CPF (comprimento)
    $n = preg_replace('/\D/', '', $cpf);
    return (strlen($n) === 11);
}
