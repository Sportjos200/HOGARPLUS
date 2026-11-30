<?php
// Guarda la foto de perfil subida en Vista/usuario/foto_perfil/.
// Devuelve la ruta relativa que se guarda en usuario.foto,
// null si no se subio ningun archivo, o lanza RuntimeException con el motivo.
function guardar_foto_perfil(?array $archivo, string $nick): ?string
{
    if (!$archivo || ($archivo['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($archivo['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($archivo['tmp_name'])) {
        throw new RuntimeException('No se pudo subir la foto');
    }
    if ($archivo['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException('La foto no debe pesar mas de 2 MB');
    }

    // Se revisa el contenido real del archivo, no solo su extension.
    $info = @getimagesize($archivo['tmp_name']);
    $tipos = [IMAGETYPE_PNG => 'png', IMAGETYPE_JPEG => 'jpg'];
    if (!$info || !isset($tipos[$info[2]])) {
        throw new RuntimeException('La foto debe ser una imagen PNG o JPG');
    }

    $extension = $tipos[$info[2]];
    $nombre = preg_replace('/[^A-Za-z0-9]/', '', $nick) . '.' . $extension;
    $carpeta = __DIR__ . '/../Vista/usuario/foto_perfil/';

    // Borrar la foto anterior con la otra extension, si existe.
    foreach ($tipos as $ext) {
        $anterior = $carpeta . preg_replace('/[^A-Za-z0-9]/', '', $nick) . '.' . $ext;
        if ($ext !== $extension && is_file($anterior)) {
            @unlink($anterior);
        }
    }

    if (!move_uploaded_file($archivo['tmp_name'], $carpeta . $nombre)) {
        throw new RuntimeException('No se pudo guardar la foto');
    }

    return 'foto_perfil/' . $nombre;
}
