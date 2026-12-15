<?php
declare(strict_types=1);

/**
 * En local no hay servidor de correo: cada mensaje se guarda como archivo
 * de texto en la carpeta mailoutput de XAMPP (C:\xampp\mailoutput).
 */
function enviar_correo(string $para, string $asunto, string $texto): void
{
    $carpeta = dirname((string)php_ini_loaded_file(), 2) . DIRECTORY_SEPARATOR . 'mailoutput';

    if (!is_dir($carpeta) && !mkdir($carpeta, 0777, true)) {
        return;
    }

    $archivo = $carpeta . DIRECTORY_SEPARATOR . date('Ymd-His') . '-' . bin2hex(random_bytes(3)) . '.txt';
    file_put_contents($archivo, "Para: $para\nAsunto: $asunto\n\n$texto\n");
}
