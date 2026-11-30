<?php
// Regla de bloqueo automatico de inquilinos:
// si la fecha de ingreso es del año 2025 o anterior, el inquilino queda bloqueado (1);
// si es de 2026 en adelante queda activo (0).
require_once __DIR__ . '/../../extend/permiso.php';

function bloqueoInquilinoPorFecha(string $fecha): int
{
    if (fecha_valida($fecha) === null) {
        throw new InvalidArgumentException('La fecha de ingreso no es valida');
    }

    return (int) substr($fecha, 0, 4) <= 2025 ? 1 : 0;
}
