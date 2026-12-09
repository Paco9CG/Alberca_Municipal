
<?php

function app_generar_token_csrf(): string {

    if (session_status() !== PHP_SESSION_ACTIVE) {
        throw new RuntimeException(
            'La sesión de PHP no está iniciada.'
        );
    }

    if (
        !isset($_SESSION['csrf_token']) ||
        !is_string($_SESSION['csrf_token'])
    ) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];

}

function app_campo_csrf(): string {

    $token = app_generar_token_csrf();

    return '<input type="hidden" name="csrf_token" value="' .
        htmlspecialchars($token, ENT_QUOTES, 'UTF-8') .
        '">';

}

function app_validar_token_csrf($token): bool {

    if (session_status() !== PHP_SESSION_ACTIVE) {
        return false;
    }

    if (
        !isset($_SESSION['csrf_token']) ||
        !is_string($_SESSION['csrf_token']) ||
        !is_string($token)
    ) {
        return false;
    }

    return hash_equals($_SESSION['csrf_token'], $token);

}
