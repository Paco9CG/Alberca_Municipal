
<?php

function app_es_requerido($valor): bool {

    if ($valor === null) {
        return false;
    }

    if (is_string($valor)) {
        return trim($valor) !== '';
    }

    if (is_array($valor)) {
        return count($valor) > 0;
    }

    return true;

}

function app_es_correo_valido(string $correo): bool {

    return filter_var(
        trim($correo),
        FILTER_VALIDATE_EMAIL
    ) !== false;

}

function app_longitud_valida(
    string $texto,
    int $minimo,
    int $maximo
): bool {

    if ($minimo < 0 || $maximo < $minimo) {
        return false;
    }

    $resultado = preg_match_all('/./us', $texto, $coincidencias);

    if ($resultado === false) {
        return false;
    }

    $longitud = count($coincidencias[0]);

    return $longitud >= $minimo && $longitud <= $maximo;

}
