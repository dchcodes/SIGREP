<?php
require_once '../../models/permissionModel.php';

use models\permissionModel;

header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    echo json_encode(['error' => 'Falta parámetro id']);
    exit;
}

$id = $_GET['id'];

$model = new permissionModel();

$admin_modulos = $model->getAdminModulos();
$user_modulos = $model->getUserModulos();

$admin_modulos_user_raw = $model->getAdminModulosByUser($id);
$user_modulos_user_raw = $model->getUserModulosByUser($id);

// Convertimos a string (esto es CLAVE para que funcione tu JS actual)
$admin_modulos_user = array_map('strval', $admin_modulos_user_raw);
$user_modulos_user = array_map('strval', $user_modulos_user_raw);

echo json_encode([
    'admin_modulos' => $admin_modulos,
    'user_modulos' => $user_modulos,
    'admin_modulos_user' => $admin_modulos_user,
    'user_modulos_user' => $user_modulos_user,
]);
