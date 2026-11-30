<?php
// Funciones compartidas por los ejercicios.
// Las usan tanto la version con formulario (ins_ejN.php)
// como la version AJAX (ins_ejN_ajx.php).

function ej_ok($t)  { return "<label style='color:green;'>" . $t . "</label>"; }
function ej_err($t) { return "<label style='color:red;'>" . $t . "</label>"; }

// Lee un campo del POST (cadena vacia si no existe)
function ej_campo($p, $k) { return isset($p[$k]) ? trim((string)$p[$k]) : ''; }

// Devuelve el numero (int o float) o null si el texto no es un numero valido
function ej_num($v) {
    $v = trim((string)$v);
    if ($v === '' || !is_numeric($v)) { return null; }
    $n = $v + 0;
    if (is_float($n) && !is_finite($n)) { return null; }
    return $n;
}

// Devuelve un entero (maximo 1 billon en valor absoluto) o null
function ej_entero($v) {
    $n = ej_num($v);
    if ($n === null || floor($n) != $n || abs($n) > 1000000000000) { return null; }
    return (int)$n;
}

// Todos los divisores positivos de $n (incluye 1 y el propio $n), ordenados
function ej_divisores($n) {
    $pequenos = array();
    $grandes  = array();
    for ($i = 1; $i * $i <= $n; $i++) {
        if ($n % $i === 0) {
            $pequenos[] = $i;
            $par = intdiv($n, $i);
            if ($par !== $i) { $grandes[] = $par; }
        }
    }
    return array_merge($pequenos, array_reverse($grandes));
}

// Maximo comun divisor (Euclides)
function ej_mcd($a, $b) {
    while ($b !== 0) { $t = $b; $b = $a % $b; $a = $t; }
    return $a;
}

// 1.- Mayor de tres numeros
function ejercicio1($p) {
    $n1 = ej_num(ej_campo($p, 'n1'));
    $n2 = ej_num(ej_campo($p, 'n2'));
    $n3 = ej_num(ej_campo($p, 'n3'));
    if ($n1 === null || $n2 === null || $n3 === null) {
        return ej_err("Escribe tres números válidos");
    }
    return ej_ok("El mayor es: " . max($n1, $n2, $n3));
}

// 2.- Divisible por 2
function ejercicio2($p) {
    $n = ej_entero(ej_campo($p, 'n1'));
    if ($n === null) { return ej_err("Escribe un número entero válido"); }
    if ($n % 2 === 0) { return ej_ok("$n es divisible por 2"); }
    return ej_ok("$n no es divisible por 2");
}

// 3.- Vocales de una frase
function ejercicio3($p) {
    $frase = ej_campo($p, 'frase');
    if ($frase === '') { return ej_err("Escribe una frase"); }
    $r = preg_match_all('/[aeiouáéíóúü]/iu', $frase, $m);
    if ($r === false) { return ej_err("La frase contiene caracteres no válidos"); }
    if ($r === 0) { return ej_ok("La frase no tiene vocales"); }
    return ej_ok("Vocales: " . htmlspecialchars(implode(', ', $m[0]), ENT_QUOTES, 'UTF-8')
               . "<br>Total: " . $r);
}

// 4.- Divisible por 2, 3, 5 o 7 (por alguno de ellos)
function ejercicio4($p) {
    $n = ej_entero(ej_campo($p, 'n1'));
    if ($n === null) { return ej_err("Escribe un número entero válido"); }
    if ($n % 2 === 0 || $n % 3 === 0 || $n % 5 === 0 || $n % 7 === 0) {
        return ej_ok("$n es divisible por 2, 3, 5 o 7");
    }
    return ej_ok("$n no es divisible ni por 2, ni por 3, ni por 5, ni por 7");
}

// 5.- Por cuales de 2, 3, 5 y 7 es divisible (todos)
function ejercicio5($p) {
    $n = ej_entero(ej_campo($p, 'n1'));
    if ($n === null) { return ej_err("Escribe un número entero válido"); }
    $lista = array();
    foreach (array(2, 3, 5, 7) as $d) {
        if ($n % $d === 0) { $lista[] = $d; }
    }
    if (count($lista) === 0) {
        return ej_ok("$n no es divisible ni por 2, ni por 3, ni por 5, ni por 7");
    }
    return ej_ok("$n es divisible por: " . implode(', ', $lista));
}

// 6.- Divisores de un numero
function ejercicio6($p) {
    $n = ej_entero(ej_campo($p, 'n1'));
    if ($n === null || $n < 1) { return ej_err("Escribe un número entero positivo"); }
    return ej_ok("Divisores de $n: " . implode(', ', ej_divisores($n)));
}

// 7.- Divisores comunes de dos numeros
function ejercicio7($p) {
    $a = ej_entero(ej_campo($p, 'n1'));
    $b = ej_entero(ej_campo($p, 'n2'));
    if ($a === null || $b === null || $a < 1 || $b < 1) {
        return ej_err("Escribe dos números enteros positivos");
    }
    $comunes = ej_divisores(ej_mcd($a, $b));
    return ej_ok("Divisores comunes de $a y $b: " . implode(', ', $comunes));
}

// 8.- Numero primo
function ejercicio8($p) {
    $n = ej_entero(ej_campo($p, 'n1'));
    if ($n === null) { return ej_err("Escribe un número entero válido"); }
    if ($n >= 2 && count(ej_divisores($n)) === 2) {
        return ej_ok("$n es primo");
    }
    return ej_ok("$n no es primo");
}
