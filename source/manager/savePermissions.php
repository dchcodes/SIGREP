<?php
require_once '../../models/permissionModel.php';

use models\permissionModel;

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Método no permitido']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['id'])) {
    echo json_encode(['error' => 'Falta id']);
    exit;
}

$id = $data['id'];
$admin_modulos = $data['admin_modulos'] ?? [];
$user_modulos = $data['user_modulos'] ?? [];

$model = new permissionModel();

try {
    $model->updateAdminModulosUser($id, $admin_modulos);
    $model->updateUserModulosUser($id, $user_modulos);
    echo json_encode(['success' => true, 'message' => 'Permisos actualizados']);
} catch (Exception $e) {
    echo json_encode(['error' => 'Error al actualizar permisos', 'details' => $e->getMessage()]);
}
