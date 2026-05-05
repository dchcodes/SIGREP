<?php
require_once("session.php");

header('Content-Type: application/json');

if (isset($_SESSION['user_rol'])) {
    echo json_encode([
        'rol' => $_SESSION['user_rol']
    ]);    
} else {
    http_response_code(403);
    echo json_encode(['error' => 'No autorizado']);
}
