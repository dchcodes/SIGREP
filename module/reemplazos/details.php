<?php

namespace models;

use models\replaceModel as replaceModel;

require_once("../../models/replaceModel.php");
require_once '../../config.php'; // Incluir configuración de base de datos
require_once("../../models/conexion.php");
require_once("../../includes/php/session_validate.php");
require_once("../../includes/php/sessions.php");
require_once("../../includes/php/url.php");

validarSesion(3);

$conn = getDBConnection();

$modelo = new replaceModel();
$reemplazoServicio = array_reverse($modelo->replaceService($user_serv));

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
    <title>Reemplazos</title>
    <!-- CSS -->
    <link rel="stylesheet" href="../../css/styles.css" />
    <style>
        .perm-header {
            font-family: "Russo One", sans-serif;
            font-size: 1.8em;
            color: #2c3e50;
            margin-bottom: 1em;
            text-align: center;
            border-bottom: 1px solid #eaeaea;
            padding-bottom: 0.5em;
        }

        .hidden {
            display: none;
        }
    </style>
    <!-- Boxicons CSS -->
    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <!-- jQuery UI -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.9.0/css/all.min.css"
        integrity="sha512-q3eWabyZPc1XTCmF+8/LuE1ozpg5xxn7iO89yfSOd5/oKvyqLngoNGsx8jq92Y8eXJ/IRxQbEC+FGSYxtk2oiw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.jsdelivr.net/npm/izitoast/dist/js/iziToast.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/izitoast/dist/css/iziToast.min.css">
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet" />
</head>

<body>
    <?php
    $toastPosition = 'bottomLeft';
    include '../../includes/php/alerts.php';
    ?>
    <?php include '../../includes/html/nav.php'; ?>
    <?php include '../../includes/html/loader.php'; ?>

    <?php if (in_array('reemplazos', $modulos_user)) { ?>
        <div class="contenedor-cs">

            <aside class="sidebar-cs">

            </aside>
            <footer class="contenido-cs">

                <div id="pagination-controls"></div>
            </footer>
        </div>
        <?php include '../../includes/html/controls.php'; ?>
        <?php include '../../includes/html/infoPanel.php'; ?>
        <?php include '../../includes/html/docPanel.php'; ?>
        <?php include '../../includes/html/modal.php'; ?>

    <?php } else { ?>

        <?php include '../../includes/html/denied.php'; ?>

    <?php } ?>

    <script src="../../js/main.js"></script>
    <script src="../../js/reemplazos/reemplazos.js"></script>

    <script>
        const BASE_URL = "../../";
    </script>

</body>

</html>