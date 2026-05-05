<?php

namespace models;

require_once("includes/php/session_validate.php");
require_once("includes/php/sessions.php");
require_once 'config.php'; // Incluir configuración de base de datos
require_once("includes/php/url.php");
require_once("models/conexion.php");

validarSesion(1);

$conn = getDBConnection();

// Obtener módulos asignados al usuario
$modulos_user = [];
$roles_autorizados_user = ['usuario', 'creador', 'administrador', 'ejecutivo', 'tecnico', 'periodista', 'admin'];

if (in_array($user_rol, $roles_autorizados_user)) {
    $sql = "SELECT modulos_user.nombre_modulo 
            FROM modulos_user 
            JOIN user_modulos ON modulos_user.id = user_modulos.modulo_id 
            WHERE user_modulos.user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user_id);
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
    <link rel="stylesheet" href="css/styles.css" />
    <link rel="stylesheet" href="css/others/main.css" />
    <script src="https://cdn.jsdelivr.net/npm/izitoast/dist/js/iziToast.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/izitoast/dist/css/iziToast.min.css">
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet" />
    <link rel="icon" href="data:," />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>

    <?php include 'includes/php/date.php'; ?>
    <?php include 'includes/php/alerts.php'; ?>
    <?php include 'includes/html/nav.php'; ?>
    <?php include 'includes/html/loader.php'; ?>
    <?php include 'includes/html/infoPanel.php'; ?>

    <div class="contenedor-interno">
        <footer class="contenido-interno contenedor-sin-estilos">

        </footer>

        <main class="sidebar-interno contenedor-sin-estilos">

        </main>
    </div>

    <!-- DataTables Core JS and CSS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <!-- DataTables Buttons Extension JS and CSS -->
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>


    <!-- Dependencies for Export Functionality -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

    <script src="js/main.js"></script>

</body>

</html>