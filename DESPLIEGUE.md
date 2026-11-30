# Publicar HOGARPLUS en internet (InfinityFree, gratis)

Al terminar, el sistema funcionará en una dirección como
`https://hogarplus.infinityfreeapp.com`, abierta las 24 horas desde cualquier lugar.

Necesitas dos archivos de la carpeta del proyecto:

- `HOGARPLUS_hosting.zip`: los archivos de la página (sin la carpeta `database`, las pruebas ni git).
- `database/bdhogarplus_hosting.sql`: la base de datos.

---

## 1. Crear la cuenta y el sitio

1. Entra a **https://www.infinityfree.com** → **Register** y crea tu cuenta (confirma el correo).
2. En el panel pulsa **Create Account** (crear cuenta de hosting).
3. Elige **subdominio gratis**, por ejemplo `hogarplus` con la terminación `.infinityfreeapp.com`.
   Si está ocupado, prueba otro (`hogarplus-uac`, `hogarplus2026`...).
4. Termina el asistente y espera a que la cuenta diga **Active** (puede tardar unos minutos).

## 2. Crear la base de datos

1. En tu cuenta de hosting abre **Control Panel** → **MySQL Databases**.
2. En "Create New Database" escribe `hogarplus` y pulsa **Create Database**.
3. Anota los datos que aparecen (los necesitarás en el paso 4):

   | Dato del panel | Ejemplo |
   |---|---|
   | MySQL Hostname | `sql123.infinityfree.com` |
   | MySQL Username | `if0_12345678` |
   | MySQL Database Name | `if0_12345678_hogarplus` |
   | MySQL Password | en el panel de la cuenta → **Account Details** → "Show" |

4. Junto a la base pulsa **Admin** (abre **phpMyAdmin**).
5. Pestaña **Importar** → **Seleccionar archivo** → elige `database/bdhogarplus_hosting.sql` → **Continuar**.
   Deben aparecer las tablas `usuario`, `unidad`, `inquilino`, `pago` y `detallepago`.

## 3. Subir los archivos

1. En el panel abre **File Manager** (Online File Manager).
2. Entra a la carpeta **htdocs**. Borra los archivos de ejemplo que trae (`index2.html` o similares).
3. Sube `HOGARPLUS_hosting.zip` dentro de `htdocs` y usa **Extract / Descomprimir**.
   Deben quedar `index.php`, `Vista/`, `Controlador/`, `extend/`... **directamente dentro de `htdocs`**
   (no dentro de otra carpeta `HOGARPLUS`).
   *Si el administrador no permite descomprimir, usa **FileZilla** con los datos de "FTP Details" del panel
   y arrastra el contenido descomprimido a `htdocs`.*

## 4. Poner los datos de la base de datos

1. En el File Manager entra a `htdocs/extend/`.
2. Copia `config.local.example.php` y renombra la copia a **`config.local.php`**
   (o crea un archivo nuevo con ese nombre).
3. Edítalo y reemplaza los 4 valores con los del paso 2:

   ```php
   define('BD_HOST', 'sql123.infinityfree.com');
   define('BD_USUARIO', 'if0_12345678');
   define('BD_CLAVE', 'la-clave-de-mysql');
   define('BD_NOMBRE', 'if0_12345678_hogarplus');
   define('BD_PUERTO', 3306);
   ```
4. Guarda.

## 5. Probar

Abre tu dirección (`https://hogarplus.infinityfreeapp.com`) y entra con:

| Usuario | Contraseña |
|---|---|
| PROPIETARIO | Hogar2026 |
| ENCARGADO | Hogar2026 |
| INQUILINO | Hogar2026 |

**Importante:** como la página ya es pública, cambia la contraseña de los 3 usuarios
desde **Perfil → Contraseña** (o crea usuarios nuevos y borra los de prueba).

## Si algo falla

| Síntoma | Causa probable |
|---|---|
| "Ocurrio un error inesperado" al iniciar sesión | Datos mal escritos en `config.local.php`, o no se importó el `.sql` |
| Página 404 / se ve la página de InfinityFree | Los archivos quedaron dentro de una subcarpeta en vez de directamente en `htdocs` |
| La página carga sin estilos | Falta la carpeta `Vista/` o se subió incompleta |
| El sitio aún no abre | La cuenta o el subdominio recién creados pueden tardar hasta 72 h en activarse (normalmente minutos) |

Para actualizar el sitio después de un cambio: vuelve a subir solo los archivos modificados
(nunca sobrescribas `extend/config.local.php`).
