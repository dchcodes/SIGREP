<?php

$logDir = __DIR__ . '/../logs';
$logFile = $logDir . '/php_errors.log';

// crear carpeta logs si no existe
if (!is_dir($logDir)) {
    mkdir($logDir, 0777, true);
}

// crear archivo log si no existe
if (!file_exists($logFile)) {
    file_put_contents($logFile, '');
}

// configurar PHP para usar ese log
ini_set('log_errors', 1);
ini_set('error_log', $logFile);
error_reporting(E_ALL);
ini_set('display_errors', 1);
