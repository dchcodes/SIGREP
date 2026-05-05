<?php

namespace controllers;

use models\replaceModel as replaceModel;

use Mailer;

require_once("../../models/replaceModel.php");
require_once("../../includes/php/Mailer.php");

class replaceControl
{
    private $replaceModel;

    public function __construct()
    {
        $this->replaceModel = new replaceModel();
    }

    public function SaveReplace()
    {
        date_default_timezone_set("America/Santiago");
        session_start();

        if (!isset($_SESSION['user_id'])) {
            $_SESSION['flash'] = [
                'tipo' => 'error',
                'titulo' => 'Acceso denegado',
                'mensaje' => 'Debe iniciar sesión para crear una solicitud de reemplazo.'
            ];
            header("Location: /sistema");
            exit;
        }

        $user = $_SESSION['user_id'];
        $serv = $_SESSION['user_serv'];
        $dep = $_SESSION['user_dep'];
        $status = 'GENERADA';
        $tipo_usuario = 'usuario';

        // Validación de campos requeridos
        $nombres_campos = [
            'dni_reemplazo' => 'RUT DEL FUNCIONARIO',
            'name_reemplazo' => 'NOMBRE DEL FUNCIONARIO',
            'planta_reemplazo' => 'PLANTA DEL FUNCIONARIO',
            'unidad_reemplazo' => 'UNIDAD DEL FUNCIONARIO',
            'calidad_reemplazo' => 'CALIDAD JURÍDICA DEL FUNCIONARIO',
            'motivo_reemplazo' => 'MOTIVO DEL REEMPLAZO',
            'dias_solicitados' => 'DÍAS SOLICITADOS',
            'desde_reemplazo' => 'FECHA INICIO DEL REEMPLAZO',
            'hasta_reemplazo' => 'FECHA TÉRMINO DEL REEMPLAZO',
            'dni_reemplazante' => 'RUT DE REEMPLAZO',
            'name_reemplazante' => 'NOMBRE DEL REEMPLAZO'
        ];

        $errores = [];

        foreach ($nombres_campos as $campo => $nombre_legible) {
            if (empty($_POST[$campo])) {
                $errores[] = "El campo <b>{$nombre_legible}</b> es obligatorio.";
            }
        }


        if (!empty($errores)) {
            $_SESSION['flash'] = [
                'tipo' => 'error',
                'titulo' => 'Faltan campos obligatorios',
                'mensajes' => $errores
            ];
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit;
        }

        // Subir archivo
        $fileData = $this->handleFileUpload();
        $foto = empty($fileData['nombre']) ? null : $fileData['nombre'];
        $extension = empty($fileData['extension']) ? null : $fileData['extension'];

        if (isset($_SESSION['user_id'])) {
            $reemplazo_id = $this->replaceModel->AddReplace([
                "dni_reemplazo" => $_POST['dni_reemplazo'],
                "name_reemplazo" => $_POST['name_reemplazo'],
                "planta_reemplazo" => $_POST['planta_reemplazo'],
                "unidad_reemplazo" => $_POST['unidad_reemplazo'],
                "calidad_reemplazo" => $_POST['calidad_reemplazo'],
                "motivo_reemplazo" => $_POST['motivo_reemplazo'],
                "dias_solicitados" => $_POST['dias_solicitados'],
                "desde_reemplazo" => $_POST['desde_reemplazo'],
                "hasta_reemplazo" => $_POST['hasta_reemplazo'],
                "dni_reemplazante" => $_POST['dni_reemplazante'],
                "name_reemplazante" => $_POST['name_reemplazante'],
                "es_continuidad" => isset($_POST['es_continuidad']) ? 'SI' : 'NO',
                "real_ho_extra" => isset($_POST['real_ho_extra']) ? 'SI' : 'NO',
                "fecha_creacion" => date('d/m/Y H:i:s'),
                "solicitante" => $user,
                "servicio" => $serv,
                "foto" => $foto,
                "extension" => $extension,
                "observacion_licencia" => empty($_POST['observacion_licencia']) ? "Sin observaciones" : $_POST['observacion_licencia']
            ]);

            if ($reemplazo_id) {
                $this->replaceModel->AddState([
                    'reemplazo_id' => $reemplazo_id,
                    'tipo_usuario' => $tipo_usuario,
                    'nombre_usuario' => $user,
                    'estado' => $status,
                    'observacion' => !empty($_POST['observacion']) ? $_POST['observacion'] : NULL,
                    'fecha' => date("Y-m-d H:i:s")
                ]);

                $_SESSION['flash'] = [
                    'tipo' => 'success',
                    'titulo' => 'Reemplazo emitido',
                    'mensaje' => 'Solicitud de reemplazo enviada correctamente. En espera de resolución.'
                ];
                header("Location: " . $_SERVER['HTTP_REFERER']);
                exit;
            } else {
                $_SESSION['flash'] = [
                    'tipo' => 'error',
                    'titulo' => 'Error inesperado',
                    'mensaje' => 'No se pudo emitir la solicitud de reemplazo.'
                ];
                header("Location: " . $_SERVER['HTTP_REFERER']);
                exit;
            }
        }
    }

    private function handleFileUpload()
    {
        $nombre_foto = $_FILES['foto']['name'] ?? '';
        $temp = $_FILES['foto']['tmp_name'] ?? '';

        if (!empty($nombre_foto)) {
            $nombre_foto_parts = explode('.', $nombre_foto);
            $extension = end($nombre_foto_parts);
            $nuevoNombre = "file" . date("YmdHis") . "." . $extension;

            if (move_uploaded_file($temp, '../../upload/reemplazos/' . $nuevoNombre)) {
                return [
                    'nombre' => $nuevoNombre,
                    'extension' => $extension
                ];
            }
        }

        return [
            'nombre' => '',
            'extension' => ''
        ];
    }
}

// Ejecutar el controlador
$obj = new replaceControl();
$obj->SaveReplace();
