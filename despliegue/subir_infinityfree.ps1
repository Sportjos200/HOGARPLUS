# ============================================================
# Sube HOGARPLUS a InfinityFree por FTP (todo automatico).
#
# Uso (PowerShell, desde la carpeta del proyecto):
#   powershell -ExecutionPolicy Bypass -File despliegue\subir_infinityfree.ps1
#
# Te pedira los datos de "FTP Details" y "MySQL Databases" del panel de InfinityFree.
# La contraseña se escribe oculta y no se guarda en ningun archivo del proyecto.
# Crea extend/config.local.php en el hosting con los datos de la base de datos.
#
# -Simular : prepara todo pero no sube nada (para probar el script).
# ============================================================
param(
    [string]$FtpHost,
    [string]$Usuario,
    [string]$BdHost,
    [string]$BdNombre,
    [switch]$Simular
)

$ErrorActionPreference = 'Stop'
$raiz = Split-Path -Parent $PSScriptRoot
$zip = Join-Path $raiz 'HOGARPLUS_hosting.zip'

function Leer([string]$valor, [string]$pregunta, [string]$porDefecto = '') {
    while (-not $valor) {
        $texto = $pregunta
        if ($porDefecto) { $texto += " [$porDefecto]" }
        $valor = (Read-Host $texto).Trim()
        if (-not $valor) { $valor = $porDefecto }
    }
    return $valor
}

# Escapa un valor para ponerlo entre comillas simples en PHP.
function Format-ParaPhp([string]$v) { return $v.Replace('\', '\\').Replace("'", "\'") }
# Escapa un valor para ponerlo entre comillas dobles en un archivo de configuracion de curl.
function Format-ParaCurl([string]$v) { return $v.Replace('\', '\\').Replace('"', '\"') }

Write-Host ''
Write-Host '=== Subir HOGARPLUS a InfinityFree ===' -ForegroundColor Cyan

# 1. Paquete de archivos: se genera desde git para que coincida con la ultima version.
Push-Location $raiz
try {
    if (Get-Command git -ErrorAction SilentlyContinue) {
        git archive --format=zip -o $zip HEAD
    }
} finally { Pop-Location }
if (-not (Test-Path $zip)) { throw "No se encontro $zip" }

Write-Host 'Datos en InfinityFree: tu cuenta de hosting > "FTP Details" y "MySQL Databases".'
$FtpHost  = Leer $FtpHost  'FTP Hostname' 'ftpupload.net'
$Usuario  = Leer $Usuario  'FTP Username (ej. if0_12345678)'
$BdHost   = Leer $BdHost   'MySQL Hostname (ej. sql123.infinityfree.com)'
$BdNombre = Leer $BdNombre 'MySQL Database Name (ej. if0_12345678_hogarplus)'

if ($Simular) {
    $clave = 'CLAVE-DE-PRUEBA'
} else {
    $seguro = Read-Host 'Contraseña del hosting (la de "FTP Details"; es la misma de MySQL)' -AsSecureString
    $bstr = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($seguro)
    try { $clave = [Runtime.InteropServices.Marshal]::PtrToStringAuto($bstr) }
    finally { [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($bstr) }
    if (-not $clave) { throw 'La contraseña no puede estar vacia' }
}

# 2. Descomprimir en una carpeta temporal y crear config.local.php.
$temp = Join-Path ([IO.Path]::GetTempPath()) ('hogarplus_' + [Guid]::NewGuid().ToString('N'))
New-Item -ItemType Directory -Path $temp | Out-Null
try {
    Expand-Archive -Path $zip -DestinationPath (Join-Path $temp 'sitio')
    $sitio = Join-Path $temp 'sitio'

    $config = @"
<?php
// Datos de conexion del hosting (generado por subir_infinityfree.ps1).
define('BD_HOST', '$(Format-ParaPhp $BdHost)');
define('BD_USUARIO', '$(Format-ParaPhp $Usuario)');
define('BD_CLAVE', '$(Format-ParaPhp $clave)');
define('BD_NOMBRE', '$(Format-ParaPhp $BdNombre)');
define('BD_PUERTO', 3306);
"@
    $utf8 = New-Object Text.UTF8Encoding $false
    [IO.File]::WriteAllText((Join-Path $sitio 'extend\config.local.php'), $config, $utf8)

    # 3. Lista de archivos a subir a htdocs/.
    $archivos = Get-ChildItem -Path $sitio -Recurse -File
    $total = $archivos.Count
    Write-Host "Archivos a subir: $total" -ForegroundColor Cyan

    # 4. Subir por lotes con curl (incluido en Windows 10/11).
    $lote = 25
    for ($i = 0; $i -lt $total; $i += $lote) {
        $parte = $archivos[$i..([Math]::Min($i + $lote, $total) - 1)]
        $cfg = New-Object Text.StringBuilder
        [void]$cfg.AppendLine('user = "' + (Format-ParaCurl "${Usuario}:$clave") + '"')
        [void]$cfg.AppendLine('ftp-create-dirs')
        foreach ($a in $parte) {
            $relativo = $a.FullName.Substring($sitio.Length + 1).Replace('\', '/')
            $local = $a.FullName.Replace('\', '/')
            [void]$cfg.AppendLine('upload-file = "' + (Format-ParaCurl $local) + '"')
            [void]$cfg.AppendLine('url = "ftp://' + $FtpHost + '/htdocs/' + $relativo + '"')
        }
        $archivoCfg = Join-Path $temp 'curl.cfg'
        [IO.File]::WriteAllText($archivoCfg, $cfg.ToString(), $utf8)

        $hasta = [Math]::Min($i + $lote, $total)
        if ($Simular) {
            Write-Host "  [simulacion] lote $($i + 1)-$hasta preparado"
            if ($i -eq 0) { Get-Content $archivoCfg | Select-Object -First 6 | ForEach-Object { Write-Host "    $_" } }
        } else {
            Write-Host "  Subiendo $($i + 1)-$hasta de $total..."
            & curl.exe --silent --show-error --fail --retry 3 --connect-timeout 30 -K $archivoCfg
            if ($LASTEXITCODE -ne 0) {
                throw "Fallo la subida (curl codigo $LASTEXITCODE). Revisa el FTP Hostname, el usuario y la contraseña."
            }
        }
        Remove-Item $archivoCfg -Force
    }

    if ($Simular) {
        Write-Host ''
        Write-Host '[simulacion] config.local.php que se subiria:' -ForegroundColor Yellow
        Get-Content (Join-Path $sitio 'extend\config.local.php') | ForEach-Object { Write-Host "    $_" }
    } else {
        Write-Host ''
        Write-Host 'Listo: archivos subidos a htdocs/.' -ForegroundColor Green
        Write-Host 'Si aun no lo hiciste, importa database\bdhogarplus_hosting.sql en phpMyAdmin.'
        Write-Host 'Luego abre tu direccion (ej. https://hogarplus.infinityfreeapp.com).'
    }
} finally {
    Remove-Item -Recurse -Force $temp -ErrorAction SilentlyContinue
    $clave = $null
}
