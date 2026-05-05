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
                <div class="container">
                    <div class="progress-container">
                        <div class="progress" id="progress"></div>
                        <div class="circle active">1</div>
                        <div class="circle">2</div>
                        <div class="circle">3</div>
                    </div>

                    <form id="multiStepForm" action="../../controllers/reemplazos/replaceControl.php" method="POST" enctype="multipart/form-data" autocomplete="off">
                        <div class="step active">
                            <div class="container-form-double">
                                <div class="left">

                                </div>
                                <div class="container-form">
                                    <div class="container-text">
                                        <div class="card-title">DATOS DEL FUNCIONARIO</div>
                                        <div class="card-subtitle">A REEMPLAZAR.</div>
                                    </div>
                                    <div class="field">
                                        <input id="search" onblur="Click(this.value)" type="text" oninput="convertirAMayusculas(this);" placeholder="NOMBRE DEL FUNCIONARIO" name="name_reemplazo">
                                    </div>
                                    <div class="field">
                                        <input id="dni" type="text" oninput="convertirAMayusculas(this);" placeholder="RUT DEL FUNCIONARIO" name="dni_reemplazo">
                                    </div>
                                    <div class="field">
                                        <input id="unidad" type="text" oninput="convertirAMayusculas(this);" placeholder="UNIDAD DEL FUNCIONARIO" name="unidad_reemplazo">
                                    </div>
                                    <div class="field">
                                        <input id="planta" type="text" oninput="convertirAMayusculas(this);" placeholder="PLANTA DEL FUNCIONARIO" name="planta_reemplazo">
                                    </div>
                                    <div class="field">
                                        <input id="calidad" type="text" oninput="convertirAMayusculas(this);" placeholder="CALIDAD JURIDICA DEL FUNCIONARIO" name="calidad_reemplazo">
                                    </div>
                                    <div class="container-end"></div>
                                    <div class="tooltip-container">
                                        <span class="tooltip">EN ESTA ETAPA DEL FORMULARIO DEBERÁN INGRESAR EL <strong>FUNCIONARIO A REEMPLAZAR.</strong></span>
                                        <span class="text"><i class="fa fa-info"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="step">
                            <div class="container-form-double">
                                <div class="left">

                                </div>
                                <div class="container-form">
                                    <div class="container-text">
                                        <div class="card-title">FECHA / MOTIVO</div>
                                        <div class="card-subtitle">DEL REEMPLAZO.</div>
                                    </div>
                                    <div class="field">
                                        <select id="motivoSelect" name="motivo_reemplazo">
                                            <option value="" selected disabled>MOTIVO DEL REEMPLAZO</option>
                                            <option value="LICENCIA MEDICA">LICENCIA MEDICA</option>
                                            <option value="FERIADO LEGAL">FERIADO LEGAL</option>
                                            <option value="FERIADO COMPENSATORIO">FERIADO COMPENSATORIO</option>
                                            <option value="PERMISO SIN GOCE DE SUELDO">PERMISO SIN GOCE DE SUELDO</option>
                                            <option value="DESCANSO COMPLEMENTARIO">DESCANSO COMPLEMENTARIO</option>
                                            <option value="PERMISO ADMINISTRATIVO">PERMISO ADMINISTRATIVO</option>
                                            <option value="DESCANSO REPARATORIO">DESCANSO REPARATORIO</option>
                                            <option value="PERMISO PATERNAL">PERMISO PATERNAL</option>
                                            <option value="PERMISO POR MATRIMONIO">PERMISO POR MATRIMONIO</option>
                                            <option value="PERMISO POR MUERTE DE FAMILIAR">PERMISO POR MUERTE DE FAMILIAR</option>
                                        </select>

                                    </div>
                                    <div id="contenedorArchivo" class="field">
                                        <input type="file" name="foto">
                                    </div>
                                    <div id="contenedorJustificacion" class="field">
                                        <textarea type="text" oninput="convertirAMayusculas(this);" placeholder="JUSTIFIQUE" rows="4" name="observacion_licencia"></textarea>
                                    </div>
                                    <div id="contenedorCheckbox" class="field">
                                        <div class="label">SI AÚN NO POSEE LA LICENCIA, MARQUE ESTÁ OPCIÓN:</div>
                                        <input type="checkbox" class="ui-checkbox" id="myCheckbox" name="es_continuidad">
                                    </div>
                                    <div class="field">
                                        <div class="label">REEMPLAZO DESDE:</div>
                                        <input type="date" id="desdeFecha" name="desde_reemplazo">
                                    </div>
                                    <div class="field">
                                        <div class="label">REEMPLAZO HASTA:</div>
                                        <input type="date" id="hastaFecha" name="hasta_reemplazo">
                                    </div>
                                    <div class="field">
                                        <input type="text" id="diasPermiso" placeholder="DIAS DEL REEMPLAZO" name="dias_solicitados" readonly>
                                    </div>
                                    <div id="error-message" class="error"></div>
                                    <div class="container-end"></div>
                                    <div class="tooltip-container">
                                        <span class="tooltip">EN ESTA ETAPA DEL FORMULARIO DEBERÁ INGRESAR<strong> MOTIVO DEL REEMPLAZO, DESDE Y HASTA QUE FECHA SE AUSENTARÁ.</strong></span>
                                        <span class="text"><i class="fa fa-info"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="step">
                            <div class="container-form-double">
                                <div class="left">

                                </div>
                                <div class="container-form">
                                    <div class="container-text">
                                        <div class="card-title">DATOS DEL REEMPLAZANTE</div>
                                        <div class="card-subtitle">QUIEN LO REALIZA.</div>
                                    </div>
                                    <div class="field">
                                        <select id="option">
                                            <option value="PERSONA CON EXPERIENCIA">PERSONA CON EXPERIENCIA</option>
                                            <option value="BUSCAR PERSONA">BUSCAR PERSONA</option>
                                        </select>
                                    </div>
                                    <div class="field">
                                        <input id="searchs" onblur="Clicks(this.value)" type="text" oninput="convertirAMayusculas(this);" placeholder="NOMBRE DEL REEMPLAZANTE" name="name_reemplazante">
                                    </div>
                                    <div class="field">
                                        <input id="dnis" type="text" placeholder="RUT DEL REEMPLAZANTE" name="dni_reemplazante">
                                    </div>
                                    <div class="field">
                                        <div class="label">SI REALIZA HORAS EXTRAORDINARIAS, MARQUE ESTÁ OPCIÓN:</div>
                                        <input type="checkbox" class="ui-checkbox" id="myCheckbox1" name="real_ho_extra">
                                    </div>
                                    <button type="submit" class="btn-send">ENVIAR</button>
                                    <div class="container-end"></div>
                                    <div class="tooltip-container">
                                        <span class="tooltip">EN ESTA ETAPA DEL FORMULARIO DEBERÁ INGRESAR<strong> QUIEN REALIZARÁ EL REEMPLAZO O SOLICITAR BUSCAR PERSONA.</strong></span>
                                        <span class="text"><i class="fa fa-info"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    <div class="btn-container">
                        <button class="btn" id="prev" disabled>ANTERIOR</button>
                        <button class="btn" id="next">SIGUIENTE</button>
                    </div>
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
                                <?php foreach ($reemplazoServicio as $rem) { ?>
                                    <?php
                                    $hoy = strtotime(date("Y-m-d"));
                                    $hasta = strtotime($rem['hasta_reemplazo']);

                                    // Calcula los días restantes
                                    $dias_restantes = floor(($hasta - $hoy) / (60 * 60 * 24));

                                    // Comprueba si quedan días
                                    if ($dias_restantes > 0) {
                                        $estado = $dias_restantes;
                                    } else {
                                        $estado = "CERRADA";
                                    }

                                    ?>
                                    <tr class="click" data-id="<?php echo htmlspecialchars($rem['id']); ?>">
                                        <td><?= $rem["id"] ?></td>
                                        <td><?= $rem["solicitante"] ?></td>
                                        <td><?= substr($rem["dni_reemplazo"], 0, -2) ?></td>
                                        <td><?= substr($rem["dni_reemplazo"], -1) ?></td>
                                        <td><?= $rem["name_reemplazo"] ?></td>
                                        <td><?= $rem["planta_reemplazo"] ?></td>
                                        <td><?= $rem["unidad_reemplazo"] ?></td>
                                        <td><?= $rem["dias_solicitados"] ?></td>
                                        <td><?= $rem["desde_reemplazo"] ?></td>
                                        <td><?= $rem["hasta_reemplazo"] ?></td>
                                        <td><?php echo $estado ?></td>
                                        <td><?= substr($rem["dni_reemplazante"], 0, -2) ?></td>
                                        <td><?= substr($rem["dni_reemplazante"], -1) ?></td>
                                        <td><?= $rem["name_reemplazante"] ?></td>
                                        <td><?= $rem["real_ho_extra"] ?></td>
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
    <script src="../../js/reemplazos/validations.js"></script>

    <script>
        const BASE_URL = "../../";
    </script>

</body>

</html>