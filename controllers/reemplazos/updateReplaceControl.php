<?php

namespace controllers;

use models\replaceModel as replaceModel;

require_once("../../models/replaceModel.php");

class updateReplaceControl
{

    private $replaceModel;

    public function __construct()
    {
        $this->replaceModel = new replaceModel();
    }

    public function UpdateReplace()
    {

        date_default_timezone_set("America/Santiago");
        session_start();

        if (!isset($_SESSION['user_id'])) {

            $_SESSION['flash'] = [
                'tipo' => 'error',
                'titulo' => 'Acceso denegado',
                'mensaje' => 'Debe iniciar sesión.'
            ];

            header("Location: /sistema");
            exit;
        }

        $errores = [];

        $nombres_campos = [
            'dni_reemplazo' => 'DNI REEMPLAZO',
            'name_reemplazo' => 'NOMBRE REEMPLAZO',
            'planta_reemplazo' => 'PLANTA',
            'unidad_reemplazo' => 'UNIDAD',
            'calidad_reemplazo' => 'CALIDAD',
            'motivo_reemplazo' => 'MOTIVO REEMPLAZO',
            'dias_solicitados' => 'DIAS SOLICITADOS',
            'desde_reemplazo' => 'FECHA INICIO',
            'hasta_reemplazo' => 'FECHA TERMINO',
            'dni_reemplazante' => 'DNI REEMPLAZANTE',
            'name_reemplazante' => 'NOMBRE REEMPLAZANTE'
        ];

        foreach ($nombres_campos as $campo => $nombre) {

            if (empty($_POST[$campo])) {
                $errores[] = "El campo <b>{$nombre}</b> es obligatorio.";
            }
        }

        if (!empty($errores)) {

            $_SESSION['flash'] = [
                'tipo' => 'error',
                'titulo' => 'Faltan campos',
                'mensajes' => $errores
            ];

            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit;
        }

        $update = $this->replaceModel->UpdateReplace([

            "id" => $_POST['id'],
            "dni_reemplazo" => $_POST['dni_reemplazo'],
            "name_reemplazo" => $_POST['name_reemplazo'],
            "planta_reemplazo" => $_POST['planta_reemplazo'],
            "unidad_reemplazo" => $_POST['unidad_reemplazo'],
            "calidad_reemplazo" => $_POST['calidad_reemplazo'],
            "motivo_reemplazo" => $_POST['motivo_reemplazo'],
            "desde_reemplazo" => $_POST['desde_reemplazo'],
            "hasta_reemplazo" => $_POST['hasta_reemplazo'],
            "dias_solicitados" => $_POST['dias_solicitados'],
            "dni_reemplazante" => $_POST['dni_reemplazante'],
            "name_reemplazante" => $_POST['name_reemplazante'],
            "es_continuidad" => isset($_POST['es_continuidad']) ? 'SI' : 'NO',
            "real_ho_extra" => isset($_POST['real_ho_extra']) ? 'SI' : 'NO',
            "observacion_licencia" => empty($_POST['observacion_licencia']) ? "Sin observaciones" : $_POST['observacion_licencia'],
            "indicador" => $_POST['indicador']
        ]);

        if ($update) {

            $_SESSION['flash'] = [
                'tipo' => 'success',
                'titulo' => 'Reemplazo actualizado',
                'mensaje' => 'El reemplazo fue actualizado correctamente.'
            ];
        } else {

            $_SESSION['flash'] = [
                'tipo' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudo actualizar el reemplazo.'
            ];
        }

        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit;
    }
}

$obj = new updateReplaceControl();
$obj->UpdateReplace();
