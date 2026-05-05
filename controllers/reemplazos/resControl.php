<?php

namespace controllers;

use models\replaceModel;

require_once("../../models/replaceModel.php");

class resControl
{
    private $replaceModel;

    public function __construct()
    {
        $this->replaceModel = new replaceModel();
    }

    public function resReplace()
    {
        date_default_timezone_set("America/Santiago");
        session_start();

        // Validar sesión
        if (!isset($_SESSION['user_id'], $_SESSION['user_rol'])) {
            $_SESSION['flash'] = [
                'tipo' => 'error',
                'titulo' => 'Acceso denegado',
                'mensaje' => 'Debe iniciar sesión para responder una solicitud de reemplazo.'
            ];
            header("Location: /sistema");
            exit;
        }

        // Validar datos POST
        $errores = [];

        if (empty($_POST['id'])) {
            $errores[] = "El <b>ID del reemplazo</b> es obligatorio.";
        }

        if (empty($_POST['estado']) || $_POST['estado'] === "SELECCIONE UNA OPCIÓN") {
            $errores[] = "Debe seleccionar un <b>estado válido</b>.";
        }

        $observacion = !empty($_POST['observacion']) ? $_POST['observacion'] : null;

        if (!empty($errores)) {
            $_SESSION['flash'] = [
                'tipo' => 'error',
                'titulo' => 'Faltan datos obligatorios',
                'mensajes' => $errores
            ];
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit;
        }

        // Preparar datos
        $data = [
            "reemplazo_id" => $_POST['id'],
            "tipo_usuario" => $_SESSION['user_rol'],
            "nombre_usuario" => $_SESSION['user_id'],
            "estado" => $_POST['estado'],
            "fecha" => date("Y-m-d H:i:s"),
            "observacion" => $observacion
        ];

        // Guardar estado
        $result = $this->replaceModel->AddState($data);

        if ($result) {
            $_SESSION['flash'] = [
                'tipo' => 'success',
                'titulo' => 'Estado guardado',
                'mensaje' => 'El estado del reemplazo fue registrado exitosamente.'
            ];
        } else {
            $_SESSION['flash'] = [
                'tipo' => 'error',
                'titulo' => 'Error al guardar',
                'mensaje' => 'No se pudo registrar el estado. Intenta más tarde.'
            ];
        }

        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit;
    }
}

$obj = new resControl();
$obj->resReplace();
