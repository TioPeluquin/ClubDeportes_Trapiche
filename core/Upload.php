<?php
/**
 * Subida segura de imágenes: se valida el contenido real (no solo la extensión),
 * se limita el tamaño y se guarda con nombre aleatorio. En la base solo se registra la ruta.
 */
declare(strict_types=1);

final class Upload
{
    private const TIPOS = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    private const MAX_BYTES = 2 * 1024 * 1024;

    /** @return array{ruta:string}|array{error:string} */
    public static function imagen(array $f, string $carpeta): array
    {
        if (($f['error'] ?? 0) !== UPLOAD_ERR_OK) {
            return ['error' => in_array($f['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)
                ? 'La imagen pesa más de 2 MB.' : 'No se pudo subir la imagen. Inténtalo de nuevo.'];
        }
        if ($f['size'] > self::MAX_BYTES) { return ['error' => 'La imagen pesa más de 2 MB.']; }
        if (!is_uploaded_file($f['tmp_name'])) { return ['error' => 'Archivo no válido.']; }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        if (!isset(self::TIPOS[$mime]) || @getimagesize($f['tmp_name']) === false) {
            return ['error' => 'Solo se aceptan imágenes JPG, PNG o WEBP.'];
        }
        $dir = ROOT . '/uploads/' . $carpeta;
        if (!is_dir($dir) && !mkdir($dir, 0755, true)) { return ['error' => 'No se pudo guardar la imagen.']; }

        $nombre = bin2hex(random_bytes(12)) . '.' . self::TIPOS[$mime];
        if (!move_uploaded_file($f['tmp_name'], "$dir/$nombre")) { return ['error' => 'No se pudo guardar la imagen.']; }
        return ['ruta' => "uploads/$carpeta/$nombre"];
    }

    /** Borra archivos de uploads/ (ignora rutas que no estén ahí). */
    public static function borrar(array $rutas): void
    {
        foreach ($rutas as $r) {
            if (is_string($r) && preg_match('#^uploads/[a-z]+/[0-9a-f]{24}\.(jpg|png|webp)$#', $r) && is_file(ROOT . '/' . $r)) {
                @unlink(ROOT . '/' . $r);
            }
        }
    }
}
