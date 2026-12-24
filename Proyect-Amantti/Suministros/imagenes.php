<?php
/**
 * Guarda la imagen que subió el administrador y devuelve el nombre con el que quedó.
 * Devuelve null si no llegó ninguna, y detiene la página si el archivo no es una imagen.
 */
function guardar_imagen(string $campo): ?string
{
    $archivo = $_FILES[$campo] ?? null;
    if (!$archivo || $archivo['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    // La extensión la escribe quien sube el archivo; lo que vale es lo que trae adentro.
    $tipos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    $tipo = $archivo['error'] === UPLOAD_ERR_OK ? (getimagesize($archivo['tmp_name'])['mime'] ?? '') : '';
    if (!isset($tipos[$tipo])) {
        http_response_code(422);
        exit('Ese archivo no es una imagen JPG, PNG, WebP o GIF. Vuelve atrás y elige otro.');
    }

    // Un nombre nuevo evita pisar la imagen de otro producto que se llame igual.
    $nombre = bin2hex(random_bytes(8)) . '.' . $tipos[$tipo];
    move_uploaded_file($archivo['tmp_name'], __DIR__ . '/../Img/' . $nombre);

    return $nombre;
}
