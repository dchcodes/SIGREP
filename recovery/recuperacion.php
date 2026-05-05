<?php
require_once("../includes/php/session.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once("PHPMailer/Exception.php");
require_once("PHPMailer/PHPMailer.php");
require_once("PHPMailer/SMTP.php");

if (!empty($_POST['user_name'])) {
    try {
        $pdo = new PDO('mysql:host=localhost;dbname=sigrep', 'root', '', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);

        $sql = "SELECT email, nombre_f FROM users WHERE user_name = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$_POST['user_name']]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result) {
            $token = bin2hex(random_bytes(16));
            $updateSql = "UPDATE users SET token = :token WHERE email = :email";
            $updateStmt = $pdo->prepare($updateSql);
            $updateStmt->execute([
                ':token' => $token,
                ':email' => $result['email']
            ]);

            $mail = new PHPMailer(true);

            // Configuración SMTP
            $mail->isSMTP();
            $mail->Host       = 'hospitalcauquenes.cl';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'no-reply@hospitalcauquenes.cl';
            $mail->Password   = 'Hcau66606913.'; // Mejor sacar esto de aquí y usar variable ambiente
            $mail->SMTPSecure = 'ssl';
            $mail->Port       = 465;

            $mail->setFrom('no-reply@hospitalcauquenes.cl');
            $mail->addAddress($result['email'], $result['nombre_f']);

            $mail->isHTML(true);
            $mail->CharSet = "UTF-8";
            $mail->Subject = 'Recuperación de clave sistema';

            $resetLink = "https://dchcodes.cl/sigrep/recovery/recuperar.php?token=$token";
            $mail->Body = "
                <p>Hola {$result['nombre_f']},</p>
                <p>Haz clic en el siguiente enlace para restablecer tu contraseña:</p>
                <p><a href='{$resetLink}'>Restablecer contraseña</a></p>
                <p>Si no solicitaste este cambio, ignora este correo.</p>
            ";

            $mail->send();

            $_SESSION['flash'] = [
                'tipo' => 'success',
                'titulo' => 'Correo enviado',
                'mensaje' => "Se ha enviado un enlace de recuperación a {$result['email']}."
            ];
        } else {
            $_SESSION['flash'] = [
                'tipo' => 'error',
                'titulo' => 'Usuario no encontrado',
                'mensaje' => 'No se ha encontrado un usuario con ese nombre.'
            ];
        }
    } catch (Exception $e) {
        $_SESSION['flash'] = [
            'tipo' => 'error',
            'titulo' => 'Error',
            'mensaje' => 'Hubo un problema al procesar la solicitud. Intenta más tarde.'
        ];
    }

    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}
