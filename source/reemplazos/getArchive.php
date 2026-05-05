<?php

require_once '../../models/replaceModel.php';

use models\replaceModel;

// Obtener el ID del archivo desde el parámetro GET
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$model = new replaceModel();

// Buscar el archivo específico por su ID
$archivo = $model->getFileById($id);

$response = [
    'archivo' => $archivo
];

header('Content-Type: application/json');
echo json_encode($response);
