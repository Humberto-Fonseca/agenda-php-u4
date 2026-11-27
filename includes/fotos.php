<?php
/**
 * Subida de la foto del contacto (multipart/form-data) a la carpeta archivos/.
 */

const FOTO_MAX_BYTES = 2 * 1024 * 1024; // 2 MB
const FOTO_TIPOS = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

/**
 * Valida y guarda la foto enviada en $_FILES['foto'].
 * Devuelve [ruta|null, error|null]. Si no se envió archivo, la ruta es null.
 */
function subirFoto(bool $obligatoria): array
{
    $archivo = $_FILES['foto'] ?? null;

    if (!$archivo || $archivo['error'] === UPLOAD_ERR_NO_FILE) {
        return [null, $obligatoria ? 'La foto es obligatoria.' : null];
    }
    if (in_array($archivo['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)
        || $archivo['size'] > FOTO_MAX_BYTES) {
        return [null, 'La foto no debe pesar más de 2 MB.'];
    }
    if ($archivo['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($archivo['tmp_name'])) {
        return [null, 'No se pudo subir la foto. Intente de nuevo.'];
    }

    // Se revisa el contenido real del archivo, no la extensión que envía el navegador.
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($archivo['tmp_name']);
    if (!isset(FOTO_TIPOS[$mime]) || @getimagesize($archivo['tmp_name']) === false) {
        return [null, 'Formato no permitido. Use una imagen JPG, PNG o WEBP.'];
    }

    // Nombre aleatorio: evita sobrescribir fotos y nombres de archivo maliciosos.
    $nombre = bin2hex(random_bytes(16)) . '.' . FOTO_TIPOS[$mime];
    if (!move_uploaded_file($archivo['tmp_name'], __DIR__ . '/../archivos/' . $nombre)) {
        return [null, 'No se pudo guardar la foto.'];
    }
    return ['archivos/' . $nombre, null];
}

/**
 * Elimina una foto guardada (solo rutas generadas por subirFoto).
 */
function borrarFoto(?string $ruta): void
{
    if ($ruta && preg_match('#^archivos/[a-f0-9]{32}\.(jpg|png|webp)$#', $ruta)) {
        $archivo = __DIR__ . '/../' . $ruta;
        if (is_file($archivo)) {
            unlink($archivo);
        }
    }
}
