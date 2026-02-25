<?php
// procesamiento/session_manager.php

// Configuración de seguridad para las cookies de sesión.
// httpOnly: La cookie no es accesible desde JavaScript.
// secure: La cookie solo se envía a través de conexiones HTTPS (desactivado para desarrollo local).
// samesite: Previene que el navegador envíe la cookie en peticiones cross-site (protección CSRF).

$cookieParams = [
    'lifetime' => 0, // La sesión dura hasta que se cierra el navegador.
    'path' => '/', // Disponible en todo el dominio.
    'domain' => null, // Dominio actual.
    'secure' => isset($_SERVER['HTTPS']), // Solo HTTPS en producción.
    'httponly' => true, // No accesible por JavaScript.
    'samesite' => 'Lax' // Protección CSRF moderada.
];

// Para PHP 7.3 y superior, podemos establecer todo en session_set_cookie_params.
if (PHP_VERSION_ID >= 70300) {
    session_set_cookie_params($cookieParams);
} else {
    // Para versiones anteriores, establecemos los parámetros individualmente.
    session_set_cookie_params(
        $cookieParams['lifetime'], 
        $cookieParams['path'], 
        $cookieParams['domain'], 
        $cookieParams['secure'], 
        $cookieParams['httponly']
    );
}

// Inicia la sesión si no hay una activa.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Regenera el ID de la sesión para prevenir ataques de fijación de sesión.
 * Esto se debe llamar después de un inicio de sesión exitoso.
 */
function regenerate_session() {
    session_regenerate_id(true);
}
