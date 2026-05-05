<?php
require_once("../includes/php/session_validate.php");
require_once("../includes/php/sessions.php");
require_once '../config.php'; // Incluir configuración de base de datos
require_once("../includes/php/url.php");

validarSesion(2);

$conn = getDBConnection();

// Obtener módulos asignados al usuario
$modulos_user = [];
$roles_autorizados_user = ['creador', 'administrador', 'ejecutivo', 'tecnico', 'periodista', 'admin'];

if (in_array($user_rol, $roles_autorizados_user)) {
    $sql = "SELECT modulos_user.nombre_modulo 
            FROM modulos_user 
            JOIN user_modulos ON modulos_user.id = user_modulos.modulo_id 
            WHERE user_modulos.user_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user_id); // "s" porque user_id es texto
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $modulos_user[] = $row['nombre_modulo'];
    }

    $stmt->close();
}

// Obtener módulos asignados a los distintos roles
$modulos_admin = [];
$roles_autorizados_admin = ['administrador', 'creador', 'ejecutivo', 'tecnico', 'periodista', 'admin'];

if (in_array($user_rol, $roles_autorizados_admin)) {
    $sql = "SELECT modulos_admin.nombre_modulo 
            FROM modulos_admin 
            JOIN admin_modulos ON modulos_admin.id = admin_modulos.modulo_id 
            WHERE admin_modulos.user_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $modulos_admin[] = $row['nombre_modulo'];
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard</title>
    <!-- CSS -->
    <link rel="stylesheet" href="../css/styles.css" />
    <script src="https://cdn.jsdelivr.net/npm/izitoast/dist/js/iziToast.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/izitoast/dist/css/iziToast.min.css">
    <!-- Boxicons CSS -->
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet" />
    <!-- JQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <?php include '../includes/php/alerts.php'; ?>
    <?php include '../includes/html/nav.php'; ?>
    <?php include '../includes/html/loader.php'; ?>
    <?php include '../includes/html/infoPanel.php'; ?>
    <?php if (in_array('compras', $modulos_user)) { ?>
    <?php } ?>
    <?php if (in_array('reemplazos', $modulos_user)) { ?>
    <?php } ?>
    <?php if (in_array('operaciones', $modulos_user)) { ?>
    <?php } ?>
    <?php if (in_array('capacitacion', $modulos_user)) { ?>
    <?php } ?>
    <?php if (in_array($user_rol, $roles_autorizados_admin)) { ?>
        <?php if (in_array('solicitudes_operaciones', $modulos_admin)) { ?>
        <?php } ?>
        <?php if (in_array('solicitudes_compras', $modulos_admin)) { ?>
        <?php } ?>
        <?php if (in_array('solicitudes_reemplazos', $modulos_admin)) { ?>
        <?php } ?>
    <?php } ?>
    <div class="container-tab--nav">
        <div class="tab-slider--nav">
            <ul class="tab-slider--tabs" role="tablist">
                <li class="tab-slider--trigger active" data-tab="tab1" aria-controls="tab1" role="tab" tabindex="0">Opción 1</li>
                <li class="tab-slider--trigger" data-tab="tab2" aria-controls="tab2" role="tab" tabindex="0">Opción 2</li>
            </ul>
        </div>
        <div class="tab-slider--container">
            <div id="tab1" class="tab-slider--body active" role="tabpanel">
                <p>Contenido de Opción 1 esta aquí.</p>
            </div>
            <div id="tab2" class="tab-slider--body" role="tabpanel">
                <p>Contenido de Opción 2 esta aquí.</p>
            </div>
        </div>
    </div>

    <script src="../js/main.js"></script>
</body>

</html>