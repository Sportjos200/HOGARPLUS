<?php
// EJEMPLO de configuracion para el hosting (InfinityFree u otro).
// 1. Copia este archivo con el nombre  config.local.php  (en esta misma carpeta extend/).
// 2. Reemplaza los valores con los que te muestra el panel del hosting
//    en "MySQL Databases".
// config.local.php NO se sube a GitHub (esta en .gitignore), asi tu clave no queda publica.

define('BD_HOST', 'sqlXXX.infinityfree.com');   // "MySQL Hostname"
define('BD_USUARIO', 'if0_XXXXXXXX');           // "MySQL Username"
define('BD_CLAVE', 'TU_CLAVE_DE_MYSQL');        // "MySQL Password" (la del panel, boton "Show")
define('BD_NOMBRE', 'if0_XXXXXXXX_hogarplus');  // "MySQL Database Name"
define('BD_PUERTO', 3306);
