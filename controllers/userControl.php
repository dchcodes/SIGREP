<?php

namespace controllers;

use models\userModel as userModel;

require_once("../models/userModel.php");

session_start();

class userControl
{
    public $user_name;
    public $user_pass;

    public function __construct()
    {
        $this->user_name = $_POST['user_name'] ?? '';
        $this->user_pass = $_POST['user_pass'] ?? '';
    }

    public function logInUser()
    {
        // ✅ Campos vacíos
        if ($this->user_name === "" || $this->user_pass === "") {
            $_SESSION['flash'] = [
                'tipo' => 'warning',
                'titulo' => 'Campos incompletos',
                'mensaje' => 'Debes ingresar usuario y contraseña.'
            ];
            header("Location: ../");
            exit();
        }

        $model = new userModel();
        $user = $model->userSearch($this->user_name);

        // 🔴 ✅ AQUÍ VALIDAS SI EL USUARIO NO EXISTE
        if ($user === false) {
            $_SESSION['flash'] = [
                'tipo' => 'error',
                'titulo' => 'Usuario no encontrado',
                'mensaje' => 'El usuario ingresado no existe.'
            ];
            header("Location: ../");
            exit();
        }

        // ✅ Usuario bloqueado
        if ($user['bloqueado'] == 1) {
            $_SESSION['flash'] = [
                'tipo' => 'warning',
                'titulo' => 'Usuario bloqueado',
                'mensaje' => 'Este usuario está bloqueado.'
            ];
            header("Location: ../");
            exit();
        }

        // ✅ Validar contraseña
        if (password_verify($this->user_pass, $user['user_pass'])) {

            $model->resetFailedAttempts($this->user_name);

            $_SESSION['user_id'] = $user['nombre_f'];
            $_SESSION['user_serv'] = $user['servicio_u'];
            $_SESSION['user_dep'] = $user['depende_a'];
            $_SESSION['user_ca'] = $user['a_cargo_de'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_rol'] = $user['rol'];

            $_SESSION['flash'] = [
                'tipo' => 'success',
                'titulo' => '¡Bienvenid@!',
                'mensaje' => "{$user['nombre_f']}!"
            ];

            header("Location: ../dashboard");
            exit();
        } else {

            // ❌ Contraseña incorrecta
            $maxFailedAttempts = 3;

            $model->incrementFailedAttempts($this->user_name);
            $intentos_fallidos = $model->getFailedAttempts($this->user_name);

            if ($intentos_fallidos >= $maxFailedAttempts) {
                $model->blockUser($this->user_name);

                $_SESSION['flash'] = [
                    'tipo' => 'error',
                    'titulo' => 'Usuario bloqueado',
                    'mensaje' => 'Has superado el número de intentos.'
                ];
            } else {
                $_SESSION['flash'] = [
                    'tipo' => 'warning',
                    'titulo' => 'Intento fallido',
                    'mensaje' => "Contraseña incorrecta. Intento: $intentos_fallidos de $maxFailedAttempts."
                ];
            }

            header("Location: ../");
            exit();
        }
    }
}

$obj = new userControl();
$obj->logInUser();
