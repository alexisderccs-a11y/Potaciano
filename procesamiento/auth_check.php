<?php
// procesamiento/auth_check.php

// Incluye el gestor de sesiones ANTES que cualquier otra cosa.
// Esto asegura que la sesión se configure de forma segura antes de usarse.
require_once __DIR__ . '/session_manager.php';

// Verificamos si el usuario está autenticado.
// La variable \$_SESSION['authenticated'] se establece en login_action.php.
if (!isset($_SESSION['authenticated']) || $_SESSION['authenticated'] !== true) {
    
    // Si no está autenticado, lo redirigimos a la página de login.
    $_SESSION['login_error'] = 'Debes iniciar sesión para acceder a esta página.';
    header('Location: ../vista/login.php');
    exit;
}

// Si la sesión es válida, el script simplemente termina y permite
// que la página que lo incluyó continúe cargándose.
