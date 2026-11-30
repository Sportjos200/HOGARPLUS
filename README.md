# HOGARPLUS

Sistema web para la gestión de cobros de alquileres (cuartos, departamentos y tiendas).

Hecho con **PHP 8 + MySQL/MariaDB** (XAMPP), **Materialize CSS**, **jQuery** y **SweetAlert2**.

## Funcionalidades

| Módulo | Qué hace | Quién lo usa |
|---|---|---|
| Usuarios | Alta, cambio de nivel, bloqueo/desbloqueo y eliminación de cuentas | PROPIETARIO |
| Unidades | Alta y edición de cuartos, departamentos o tiendas, con su alquiler mensual y estado | PROPIETARIO, ENCARGADO |
| Inquilinos | Alta, edición y eliminación; DNI único; bloqueo automático según la fecha de ingreso; cuenta de acceso opcional | PROPIETARIO (todos), ENCARGADO (los que registró) |
| Cobros | Registro del cobro (unidad, meses, medio de pago). Guarda la cabecera (`pago`) y el detalle (`detallepago`) en una transacción; el total se calcula en el servidor | PROPIETARIO, ENCARGADO |
| Mis cobros | Historial de pagos del inquilino que inició sesión | INQUILINO |
| Perfil | Foto, nombre, correo y contraseña | Todos |
| Ejercicios AJAX | Suma, mayor de 3 números, divisibilidad, vocales, divisores, primos | Todos |

## Instalación

1. Instala [XAMPP](https://www.apachefriends.org/) y enciende **Apache** y **MySQL**.
2. Copia esta carpeta en `C:\xampp\htdocs\HOGARPLUS`.
3. Crea la base de datos: en phpMyAdmin importa `database/bdhogarplus.sql`, o en una terminal:
   ```
   C:\xampp\mysql\bin\mysql -u root < database\bdhogarplus.sql
   ```
4. Abre **http://localhost/HOGARPLUS/**

¿Quieres publicarlo en internet? Sigue la guía [DESPLIEGUE.md](DESPLIEGUE.md) (InfinityFree, gratis).

La ruta base se calcula sola, así que el sistema también funciona si la carpeta tiene otro nombre.
Si tu MySQL usa otro usuario o contraseña, copia `extend/config.local.example.php` como `extend/config.local.php` y pon tus datos.

> ¿Ya tenías la base de datos de la versión anterior? Ejecuta `database/migracion_v2.sql`.
> Conserva los datos y convierte fechas, encargados y contraseñas al formato nuevo.

## Usuarios de prueba

| Usuario | Contraseña | Nivel |
|---|---|---|
| PROPIETARIO | Hogar2026 | PROPIETARIO |
| ENCARGADO | Hogar2026 | ENCARGADO |
| INQUILINO | Hogar2026 | INQUILINO (vinculado al inquilino "INQUILINO UNO") |

## Estructura

```
conexion/        Conexión a la base de datos y manejo de errores
extend/          Configuración, permisos (roles y CSRF), cabecera, menús, scripts y avisos
Controlador/     Lógica de cada módulo (reciben formularios y AJAX)
Vista/           Pantallas, CSS, JS, fuentes e imágenes
cobros/          Registro de cobro para un inquilino concreto
perfil/          Perfil del usuario
login/           Inicio y cierre de sesión
database/        Script de la base de datos y migración
pruebas/         Pruebas automáticas por HTTP
```

### Base de datos

```
usuario 1──* inquilino (idEncargado: quién lo registró)
usuario 1──1 inquilino (idUsuario: cuenta de acceso del inquilino, opcional)
inquilino 1──* pago 1──* detallepago *──1 unidad
```

## Seguridad

- Contraseñas con `password_hash()` (bcrypt). Las cuentas antiguas con SHA1 se convierten solas al iniciar sesión.
- Control de acceso por nivel en el servidor (`requerir_nivel()` en `extend/permiso.php`), no solo en el menú.
- Todas las acciones que cambian datos usan POST con token CSRF.
- Consultas preparadas (`prepare`/`bind_param`) contra inyección SQL.
- Salidas escapadas con `e()` contra XSS.
- La foto de perfil se valida por su contenido real (PNG/JPG, máximo 2 MB).
- El ID de sesión se regenera al iniciar sesión.

## Pruebas

Con XAMPP encendido y la base de datos de prueba cargada, ejecuta en **Git Bash**:

```
bash pruebas/prueba_http.sh
```

Recorre login, permisos, CSRF, unidades, inquilinos, cobros, "Mis cobros", usuarios y perfil (84 comprobaciones).
Crea datos temporales y los borra al terminar.
