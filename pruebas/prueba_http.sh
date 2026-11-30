#!/bin/bash
# Pruebas de punta a punta de HOGARPLUS (por HTTP, con curl).
# Requisitos: XAMPP encendido, base bdhogarplus con los datos de prueba.
# Uso (Git Bash):  bash pruebas/prueba_http.sh
# Crea datos de prueba temporales y los borra al final.
S="$(mktemp -d)"; B="${HOGARPLUS_URL:-http://localhost/HOGARPLUS}"
MYSQL="${MYSQL:-/c/xampp/mysql/bin/mysql}"
printf "%s" "Usuario Peña" > "$S/nombre_usuario.txt"
login(){ rm -f "$S/c_$1"; curl -s -c "$S/c_$1" -b "$S/c_$1" -o /dev/null -w "%{redirect_url}" -d "usuario=$1&contra=$2" $B/login/index.php; }
tok(){ curl -s -b "$S/c_$1" "$B/$2" | sed -n 's/.*name="csrf" value="\([0-9a-f]*\)".*/\1/p' | head -1; }
post(){ local u=$1 url=$2; shift 2; curl -s -b "$S/c_$u" -o /dev/null -w "%{redirect_url}" "$@" "$B/$url"; }
check(){ local name="$1" got="$2" want="$3"; if printf '%s' "$got" | grep -q -- "$want"; then echo "OK   $name"; else echo "FAIL $name -> [$got] (esperaba: $want)"; fi; }
pagina(){ local u=$1 p=$2; local out code; out=$(curl -s -b "$S/c_$u" -w "\n%{http_code}" "$B/$p"); code=$(printf '%s' "$out" | tail -1); if printf '%s' "$out" | grep -qiE "Warning|Fatal error|Notice|Deprecated|Uncaught|error inesperado"; then echo "FAIL $u $p -> PHP error"; printf '%s' "$out" | grep -iE "Warning|Fatal|Notice|Deprecated|Uncaught" | head -3; else echo "OK   $u $p -> $code"; fi; }
sql(){ "$MYSQL" -u root --default-character-set=utf8mb4 -N bdhogarplus -e "$1"; }
HOY=$(date +%Y-%m-%d)

echo "== Login"
check "login propietario" "$(login PROPIETARIO Hogar2026)" "Bienvenido"
check "login encargado (SHA1 -> bcrypt)" "$(login ENCARGADO Hogar2026)" "Bienvenido"
check "login inquilino" "$(login INQUILINO Hogar2026)" "Bienvenido"
check "login clave mala" "$(curl -s -o /dev/null -w '%{redirect_url}' -d 'usuario=PROPIETARIO&contra=Malaclave1' $B/login/index.php)" "incorrecto"
check "hash encargado migrado" "$(sql "SELECT LEFT(pass,4) FROM usuario WHERE nick='ENCARGADO'")" '2y'

echo "== Paginas"
for p in inicio/ Vista/usuario/index.php Vista/unidad/index.php Vista/unidad1/index.php Vista/inquilino/index.php "Vista/inquilino/editar_inquilino.php?id=1" Vista/pago/index.php "cobros/alta_cobros.php?id=1" Vista/detallepago/index.php perfil/index.php perfil/perfil.php Vista/sumas/sumasajx.php Vista/mayor/mayorajx.php Vista/primo/primoajx.php Vista/vocales/vocalesajx.php; do pagina PROPIETARIO "$p"; done
for p in Vista/inquilino/index.php Vista/pago/index.php Vista/unidad/index.php; do pagina ENCARGADO "$p"; done
for p in inicio/ Vista/miscobros/index.php Vista/detallepago/index.php perfil/perfil.php; do pagina INQUILINO "$p"; done

echo "== Permisos"
check "inquilino -> usuarios" "$(curl -s -b $S/c_INQUILINO -o /dev/null -w '%{redirect_url}' $B/Vista/usuario/index.php)" "permisos"
check "inquilino -> pagos" "$(curl -s -b $S/c_INQUILINO -o /dev/null -w '%{redirect_url}' $B/Vista/pago/index.php)" "permisos"
check "encargado -> usuarios" "$(curl -s -b $S/c_ENCARGADO -o /dev/null -w '%{redirect_url}' $B/Vista/usuario/index.php)" "permisos"
check "propietario -> mis cobros" "$(curl -s -b $S/c_PROPIETARIO -o /dev/null -w '%{redirect_url}' $B/Vista/miscobros/index.php)" "permisos"
check "anonimo -> inicio" "$(curl -s -o /dev/null -w '%{redirect_url}' $B/inicio/)" "/HOGARPLUS/$"
TP=$(tok PROPIETARIO Vista/unidad/index.php); TE=$(tok ENCARGADO Vista/pago/index.php); TI=$(tok INQUILINO perfil/perfil.php)
check "tokens csrf obtenidos" "${#TP}${#TE}${#TI}" "646464"
check "POST sin csrf rechazado" "$(post PROPIETARIO Controlador/unidad/eliminar_unidad.php -d id=3)" "expiro"
check "GET eliminar rechazado" "$(curl -s -b $S/c_PROPIETARIO -o /dev/null -w '%{redirect_url}' "$B/Controlador/unidad/eliminar_unidad.php?id=3")" "formulario"
check "inquilino POST up_nivel" "$(post INQUILINO Controlador/usuario/up_nivel.php -d "id=3&nivel=PROPIETARIO&csrf=$TI")" "permisos"

echo "== Unidades"
check "alta unidad" "$(post PROPIETARIO Controlador/unidad/ins_unidad.php -d "Nombre=cuarto%20test&Inmueble=EDIFICIO%20PRUEBA&Estado=LIBRE&Precio=400&csrf=$TP")" "guardado"
UID_=$(sql "SELECT idUnidad FROM unidad WHERE Nombre='CUARTO TEST'")
check "unidad guardada en mayusculas" "$UID_" "[0-9]"
check "unidad duplicada" "$(post PROPIETARIO Controlador/unidad/ins_unidad.php -d "Nombre=CUARTO%20TEST&Inmueble=EDIFICIO%20PRUEBA&Estado=LIBRE&Precio=400&csrf=$TP")" "Ya+existe"
check "estado invalido" "$(post PROPIETARIO Controlador/unidad/ins_unidad.php -d "Nombre=X1&Inmueble=Y&Estado=ROTO&Precio=1&csrf=$TP")" "estado+no+es+valido"
check "editar unidad" "$(post PROPIETARIO Controlador/unidad/up_unidad.php -d "id=$UID_&Nombre=CUARTO%20TEST&Inmueble=EDIFICIO%20PRUEBA&Estado=OCUPADO&Precio=450.5&csrf=$TP")" "actualizado"
check "precio editado" "$(sql "SELECT precio FROM unidad WHERE idUnidad=$UID_")" "450.50"
check "ajax nombre unidad" "$(curl -s -b $S/c_PROPIETARIO -d 'unidad=cuarto test' $B/Controlador/unidad/ajax_validacion_unidad.php)" "ya existe"

echo "== Inquilinos (encargado)"
check "alta inquilino" "$(post ENCARGADO Controlador/inquilino/ins_inquilinos.php -d "nombre=Jos%C3%A9&apellido=Pe%C3%B1a%20Ruiz" -d "dni=12345678&fecha=2026-10-01&celular=987654321&idUsuario=0&csrf=$TE")" "registrado"
IID=$(sql "SELECT idInquilino FROM inquilino WHERE dni='12345678'")
check "encargado asignado por id" "$(sql "SELECT u.nick FROM inquilino i JOIN usuario u ON u.idUsuario=i.idEncargado WHERE i.idInquilino=$IID")" "ENCARGADO"
check "nombre con tilde/ñ" "$(sql "SELECT CONCAT(Nombre,' ',Apellido) FROM inquilino WHERE idInquilino=$IID")" "JOSÉ PEÑA RUIZ"
check "dni duplicado" "$(post ENCARGADO Controlador/inquilino/ins_inquilinos.php -d "nombre=Ana&apellido=Lopez&dni=12345678&fecha=2026-10-01&csrf=$TE")" "DNI"
check "fecha invalida" "$(post ENCARGADO Controlador/inquilino/ins_inquilinos.php -d "nombre=Ana&apellido=Lopez&dni=87654321&fecha=2026-02-30&csrf=$TE")" "fecha"
check "editar con fecha 2025" "$(post ENCARGADO Controlador/inquilino/up_inquilinos.php -d "apellido=Pe%C3%B1a%20Ruiz&id=$IID&nombre=Jose&dni=12345678&fecha=2025-05-01&celular=987654321&csrf=$TE")" "actualizado"
check "bloqueo automatico = 1" "$(sql "SELECT bloqueo FROM inquilino WHERE idInquilino=$IID")" "1"
check "encargado no edita inquilino ajeno" "$(post ENCARGADO Controlador/inquilino/up_inquilinos.php -d "id=1&nombre=X&apellido=Y&dni=00000001&fecha=2026-03-01&csrf=$TE")" "No+puedes"
check "encargado no ve inquilino ajeno" "$(curl -s -b $S/c_ENCARGADO $B/Vista/inquilino/index.php | grep -c '00000001')" "^0$"
check "propietario ve todos" "$(curl -s -b $S/c_PROPIETARIO $B/Vista/inquilino/index.php | grep -c '12345678')" "^1$"
check "ajax dni" "$(curl -s -b $S/c_ENCARGADO -d 'dni=12345678' $B/Controlador/inquilinos/ajax_validacion_inquilino.php)" "ya existe"

echo "== Cobros"
check "cobro encargado 2 meses" "$(post ENCARGADO Controlador/pago/ins_pagos.php -d "inq=$IID&uni=$UID_&meses=2&fecha_registro=$HOY&medio=YAPE&csrf=$TE")" "registrado"
PID=$(sql "SELECT MAX(idPago) FROM pago WHERE IdInquilino=$IID")
check "total calculado en servidor (450.5x2)" "$(sql "SELECT total FROM pago WHERE idPago=$PID")" "901.00"
check "detalle creado" "$(sql "SELECT CONCAT(IdUnidad,'|',meses,'|',precio,'|',subtotal) FROM detallepago WHERE IdPago=$PID")" "$UID_|2|450.50|901.00"
check "encargado no cobra a inquilino ajeno" "$(post ENCARGADO Controlador/pago/ins_pagos.php -d "inq=1&uni=1&meses=1&fecha_registro=2026-11-01&medio=EFECTIVO&csrf=$TE")" "permiso"
check "fecha futura rechazada" "$(post ENCARGADO Controlador/pago/ins_pagos.php -d "inq=$IID&uni=1&meses=1&fecha_registro=2099-01-01&medio=EFECTIVO&csrf=$TE")" "fecha"
check "medio invalido" "$(post ENCARGADO Controlador/pago/ins_pagos.php -d "inq=$IID&uni=1&meses=1&fecha_registro=2026-11-01&medio=BITCOIN&csrf=$TE")" "medio"
check "lista cobros muestra total" "$(curl -s -b $S/c_ENCARGADO $B/Vista/pago/index.php | grep -c 'S/ 901.00')" "[1-9]"
DID=$(sql "SELECT idDetallePago FROM detallepago WHERE IdPago=$PID")
check "ajax detalle" "$(curl -s -b $S/c_ENCARGADO -d "detalle=$DID" $B/Controlador/detallepago/ajax_validacion_detalle.php)" "ya existe"
check "inquilino no ve detalle ajeno" "$(curl -s -b $S/c_INQUILINO -d "detalle=$DID" $B/Controlador/detallepago/ajax_validacion_detalle.php)" "disponible"
check "unidad con cobros no se borra" "$(post PROPIETARIO Controlador/unidad/eliminar_unidad.php -d "id=$UID_&csrf=$TP")" "cobros+registrados"

echo "== Mis cobros (inquilino)"
check "inquilino ve su cobro (CUARTO 101)" "$(curl -s -b $S/c_INQUILINO $B/Vista/miscobros/index.php | grep -c 'CUARTO 101')" "[1-9]"
check "inquilino no ve cobro ajeno" "$(curl -s -b $S/c_INQUILINO $B/Vista/miscobros/index.php | grep -c '901.00')" "^0$"

echo "== Usuarios"
check "alta usuario" "$(post PROPIETARIO Controlador/usuario/ins_usuario.php -F "nick=pruebatest1" -F "pass1=Clave12345" -F "pass2=Clave12345" -F "nivel=ENCARGADO" -F "nombre=<$S/nombre_usuario.txt" -F "correo=" -F "csrf=$TP")" "registrado"
NUID=$(sql "SELECT idUsuario FROM usuario WHERE nick='PRUEBATEST1'")
check "nivel invalido" "$(post PROPIETARIO Controlador/usuario/ins_usuario.php -F "nick=pruebatest2" -F "pass1=Clave12345" -F "pass2=Clave12345" -F "nivel=ADMIN" -F "nombre=X Y" -F "csrf=$TP")" "nivel"
check "bloquear usuario" "$(post PROPIETARIO Controlador/usuario/bloqueo_manual.php -d "id=$NUID&csrf=$TP")" "bloqueado"
check "bloqueado no entra" "$(login PRUEBATEST1 Clave12345)" "incorrecto"
check "desbloquear" "$(post PROPIETARIO Controlador/usuario/bloqueo_manual.php -d "id=$NUID&csrf=$TP")" "desbloqueado"
check "nuevo usuario entra" "$(login PRUEBATEST1 Clave12345)" "Bienvenido"
check "cambiar nivel" "$(post PROPIETARIO Controlador/usuario/up_nivel.php -d "id=$NUID&nivel=INQUILINO&csrf=$TP")" "actualizado"
PROP_ID=$(sql "SELECT idUsuario FROM usuario WHERE nick='PROPIETARIO'")
check "no borrarse a si mismo" "$(post PROPIETARIO Controlador/usuario/eliminar_usuario.php -d "id=$PROP_ID&csrf=$TP")" "propio"
check "ajax nick" "$(curl -s -b $S/c_PROPIETARIO -d 'nick=pruebatest1' $B/Controlador/usuario/ajax_validacion_nick.php)" "ya existe"
check "eliminar usuario" "$(post PROPIETARIO Controlador/usuario/eliminar_usuario.php -d "id=$NUID&csrf=$TP")" "eliminado"

echo "== Perfil"
check "pass actual mala" "$(post INQUILINO Controlador/perfil/up_pass.php -d "actual=Mala12345&pass1=Hogar2027&pass2=Hogar2027&csrf=$TI")" "actual+no+es+correcta"
check "cambiar datos perfil" "$(post INQUILINO Controlador/perfil/up_nivel.php -d "nombre=Inquilino%20de%20prueba&correo=inquilino@hogarplus.test&csrf=$TI")" "actualizados"
check "nombre perfil en mayusculas" "$(sql "SELECT nombre FROM usuario WHERE nick='INQUILINO'")" "INQUILINO DE PRUEBA"

echo "== Limpieza de datos de prueba"
check "eliminar cobro" "$(post ENCARGADO Controlador/pago/eliminar_pago.php -d "id=$PID&csrf=$TE")" "eliminado"
check "detalle borrado en cascada" "$(sql "SELECT COUNT(*) FROM detallepago WHERE IdPago=$PID")" "^0$"
check "eliminar inquilino" "$(post ENCARGADO Controlador/inquilino/eliminar_inquilino.php -d "id=$IID&csrf=$TE")" "eliminado"
check "eliminar unidad" "$(post PROPIETARIO Controlador/unidad/eliminar_unidad.php -d "id=$UID_&csrf=$TP")" "eliminado"
check "salir" "$(curl -s -b $S/c_PROPIETARIO -o /dev/null -w '%{redirect_url}' $B/login/salir.php)" "HOGARPLUS"
