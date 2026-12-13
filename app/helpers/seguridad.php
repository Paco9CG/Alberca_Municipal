<?php

// Bits de la máscara hexadecimal de permisos
const PERM_SOCIOS = 1;
const PERM_INSCRIBIR = 2;
const PERM_PROGRAMAR = 4;
const PERM_CATALOGOS = 8;
const PERM_AGENDA = 16;
const PERM_USUARIOS = 32;
const PERM_BITACORA = 64;
const PERM_VER_SESIONES = 128;

const APP_PERMISOS = [
    PERM_SOCIOS => 'Socios',
    PERM_INSCRIBIR => 'Inscribir y cancelar',
    PERM_PROGRAMAR => 'Programar sesiones',
    PERM_CATALOGOS => 'Instructores y actividades',
    PERM_AGENDA => 'Mi agenda (instructor)',
    PERM_USUARIOS => 'Usuarios y permisos',
    PERM_BITACORA => 'Bitácora',
    PERM_VER_SESIONES => 'Ver sesiones',
];

function app_hash_pwd(int $usuarioId, string $contrasena): string {
    return hash_pbkdf2('sha256', $contrasena, 'alberca:' . $usuarioId, 100000, 32);
}

// Convierte el error de Oracle en un mensaje claro para la pantalla
function app_mensaje_oracle(Throwable $error): string {

    $texto = $error->getMessage();

    if (preg_match('/ORA-(20\d{3}):\s*([^\r\n]+)/', $texto, $m)) {
        return $m[2] . ' (ORA-' . $m[1] . ')';
    }

    $conocidos = [
        'ORA-00001' => 'Ese registro ya existe.',
        'ORA-02290' => 'Un valor no cumple las reglas (revisa cupo, horario, costo o fechas).',
        'ORA-02291' => 'El registro relacionado no existe.',
        'ORA-12899' => 'Un texto es demasiado largo.',
        'ORA-01438' => 'Un número es demasiado grande.',
    ];

    foreach ($conocidos as $codigo => $mensaje) {
        if (str_contains($texto, $codigo)) {
            return $mensaje . ' (' . $codigo . ')';
        }
    }

    return preg_match('/ORA-\d{5}/', $texto, $m) ? 'Error de Oracle ' . $m[0] . '.' : '';

}