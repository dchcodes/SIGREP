<?php

require_once("session.php");

function validarSesion(int $niveles = 1): void
{

    if (!isset($_SESSION['user_id'])) {
        $rutaRedireccion = str_repeat('../', $niveles) . 'sigrep';
        mostrarAlertaSesionCaducada($rutaRedireccion);
        exit();
    }
}

function mostrarAlertaSesionCaducada(string $rutaRedireccion): void
{
    $mensaje = 'Debe iniciar sesión nuevamente.';
    $titulo  = 'Sesión caducada';
    include __DIR__ . '/../templates/session_expired.php';
}
