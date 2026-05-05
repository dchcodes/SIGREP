<?php

require_once '../../models/replaceModel.php';

use models\replaceModel;

$replaceId = isset($_GET['id']) ? intval($_GET['id']) : 0;

$model = new replaceModel();

$reemplazo = $model->getReplaceById($replaceId);

$estados = $model->getStatesByReplace($replaceId);
$response = [
    'reemplazo' => $reemplazo,
    'estados' => $estados
];

header('Content-Type: application/json');
echo json_encode($response);
