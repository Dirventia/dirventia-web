<?php
/**
 * DIRVENTIA · Envío del formulario de contacto.
 * Envía un aviso a DESTINO. No envía respuesta automática al usuario.
 * El remitente lo pone el servidor de Hostinger (noreply@srvXXXX.main-hosting.eu):
 * si el mensaje dijera venir de @dirventia.com sin firma DKIM, fallaría DMARC y
 * llegaría como spam. «Responder» va al correo del cliente (Reply-To).
 */

// ---------- Configuración ----------
const DESTINO   = 'contacto@dirventia.com';   // Dónde llegan las solicitudes
const ASUNTO    = 'Nueva solicitud desde dirventia.com';
const MIN_SEGUNDOS = 4;                        // Tiempo mínimo para rellenar (antispam)

header('X-Robots-Tag: noindex');

function volver(string $error): void {
    header('Location: contacto.html?error=' . $error, true, 303);
    exit;
}
function limpiar(string $clave, int $max): string {
    $v = trim((string)($_POST[$clave] ?? ''));
    $v = str_replace(["\r", "\0"], '', $v);
    return mb_substr($v, 0, $max);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contacto.html', true, 303);
    exit;
}

// Antispam: campo trampa relleno o envío demasiado rápido → se descarta en silencio
$t = (int)($_POST['t'] ?? 0);
if (!empty($_POST['web']) || ($t > 0 && time() - $t < MIN_SEGUNDOS)) {
    header('Location: gracias.html', true, 303);
    exit;
}

$nombre   = limpiar('nombre', 120);
$empresa  = limpiar('empresa', 120);
$correo   = limpiar('correo', 160);
$telefono = limpiar('telefono', 30);
$equipo   = limpiar('equipo', 40);
$mensaje  = limpiar('mensaje', 3000);

if (($_POST['privacidad'] ?? '') !== 'si') volver('privacidad');
if ($nombre === '' || $empresa === '' || $equipo === '' || $mensaje === ''
    || !filter_var($correo, FILTER_VALIDATE_EMAIL)) volver('campos');

// Evita inyección de cabeceras
foreach ([$nombre, $empresa, $correo] as $v) {
    if (preg_match('/[\n\r]|content-type:|bcc:|cc:/i', $v)) volver('campos');
}

$cuerpo = "Nueva solicitud de primera reunión\n"
        . "----------------------------------\n"
        . "Nombre:   $nombre\n"
        . "Empresa:  $empresa\n"
        . "Correo:   $correo\n"
        . "Teléfono: " . ($telefono !== '' ? $telefono : '—') . "\n"
        . "Equipo comercial: $equipo\n\n"
        . "Mensaje:\n$mensaje\n\n"
        . "----------------------------------\n"
        . "Consentimiento de privacidad: sí · " . date('d/m/Y H:i') . "\n";

$cabeceras = [
    'Reply-To' => $correo,
    'Content-Type' => 'text/plain; charset=UTF-8',
];
$asunto = '=?UTF-8?B?' . base64_encode(ASUNTO . ' · ' . $empresa) . '?=';

if (mail(DESTINO, $asunto, $cuerpo, $cabeceras)) {
    header('Location: gracias.html', true, 303);
} else {
    volver('envio');
}
exit;
