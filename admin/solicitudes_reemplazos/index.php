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

$reemplazos = array_reverse(($modelo->getAllReplace()));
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

    <?php if (in_array('solicitudes_reemplazos', $modulos_admin)) { ?>
        <div class="contenedor-cs">
            <aside class="sidebar-cs">
                <div class="container">
                    <form id="multiStepForm" action="../../controllers/reemplazos/resControl.php" method="POST" autocomplete="off">
                        <div class="step active">
                            <div class="container-form">
                                <div class="container-text">
                                    <div class="card-title">FORMULARIO PARA RESPUESTAS</div>
                                    <div class="card-subtitle">A SOLICITUDES.</div>
                                </div>
                                <?php include '../../includes/html/answer.php'; ?>
                                <button type="submit" class="btn-send">ENVIAR</button>
                                <div class="container-end"></div>
                            </div>
                        </div>
                    </form>
                </div>
            </aside>
            <footer class="contenido-cs">
                <div id="custom-controls"></div>
                <div id="table-container">
                    <div class="table-responsive">
                        <table id="myTable" class="table export-all">
                            <thead class="thead-light">
                                <tr>
                                    <th>ID</th>
                                    <th>SOLICITANTE</th>
                                    <th>RUT</th>
                                    <th>DV</th>
                                    <th>FUNCIONARIO</th>
                                    <th>CONTRATO</th>
                                    <th>UNIDAD</th>
                                    <th>DIAS</th>
                                    <th>DESDE</th>
                                    <th>HASTA</th>
                                    <th>FIN CONTRATO</th>
                                    <th>RUT</th>
                                    <th>DV</th>
                                    <th>REEMPLAZANTE</th>
                                    <th>HORA EXTRA</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($reemplazos as $rem) { ?>
                                    <?php
                                    $hoy = strtotime(date("Y-m-d"));
                                    $hasta = strtotime($rem['hasta_reemplazo']);

                                    // Calcula los días restantes
                                    $dias_restantes = floor(($hasta - $hoy) / (60 * 60 * 24));

                                    // Comprueba si quedan días
                                    $estado = $dias_restantes > 0 ? $dias_restantes : "CERRADA";
                                    ?>
                                    <tr class="click" onclick="setId(<?php echo htmlspecialchars($rem['id']); ?>)" data-id="<?php echo htmlspecialchars($rem['id']); ?>">
                                        <td><?php echo htmlspecialchars($rem["id"]); ?></td>
                                        <td><?php echo htmlspecialchars($rem["solicitante"]); ?></td>
                                        <td><?php echo htmlspecialchars(substr($rem["dni_reemplazo"], 0, -2)); ?></td>
                                        <td><?php echo htmlspecialchars(substr($rem["dni_reemplazo"], -1)); ?></td>
                                        <td><?php echo htmlspecialchars($rem["name_reemplazo"]); ?></td>
                                        <td><?php echo htmlspecialchars($rem["planta_reemplazo"]); ?></td>
                                        <td><?php echo htmlspecialchars($rem["unidad_reemplazo"]); ?></td>
                                        <td><?php echo htmlspecialchars($rem["dias_solicitados"]); ?></td>
                                        <td><?php echo htmlspecialchars($rem["desde_reemplazo"]); ?></td>
                                        <td><?php echo htmlspecialchars($rem["hasta_reemplazo"]); ?></td>
                                        <td><?php echo htmlspecialchars($estado); ?></td>
                                        <td><?php echo htmlspecialchars(substr($rem["dni_reemplazante"], 0, -2)); ?></td>
                                        <td><?php echo htmlspecialchars(substr($rem["dni_reemplazante"], -1)); ?></td>
                                        <td><?php echo htmlspecialchars($rem["name_reemplazante"]); ?></td>
                                        <td><?php echo htmlspecialchars($rem["real_ho_extra"]); ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <?php include '../../includes/html/controls.php'; ?>
                    </div>
                </div>
                <?php include '../../includes/html/scrollHorizontal.php'; ?>
                <div id="pagination-controls"></div>
            </footer>
        </div>
        <?php include '../../includes/html/infoPanel.php'; ?>
        <?php include '../../includes/html/docPanel.php'; ?>
        <?php include '../../includes/html/modal.php'; ?>

    <?php } else { ?>

        <?php include '../../includes/html/denied.php'; ?>

    <?php } ?>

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

    <script src="../../js/main.js"></script>
    <script src="../../js/reemplazos/reemplazos.js"></script>

    <script>
        const BASE_URL = "../../";
    </script>

</body>

</html>