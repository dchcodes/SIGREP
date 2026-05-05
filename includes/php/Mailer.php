<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once(__DIR__ . "/../../PHPMailer/PHPMailer.php");
require_once(__DIR__ . "/../../PHPMailer/SMTP.php");
require_once(__DIR__ . "/../../PHPMailer/Exception.php");

class Mailer
{
    private $mail;

    public function __construct()
    {
        $this->mail = new PHPMailer(true);
        $this->setup();
    }

    private function setup()
    {
        $this->mail->isSMTP();
        $this->mail->Host = 'hospitalcauquenes.cl';
        $this->mail->SMTPAuth = true;
        $this->mail->Username = 'no-reply@hospitalcauquenes.cl';       // Cambia esto
        $this->mail->Password = 'Hcau66606913.';        // Contraseña de aplicación
        $this->mail->SMTPSecure = 'ssl';
        $this->mail->Port = 465;
        $this->mail->setFrom('no-reply@hospitalcauquenes.cl'); // Remitente
        $this->mail->isHTML(true);
    }

    public function send($to, $subject, $body)
    {
        try {
            $this->mail->clearAllRecipients();
            $this->mail->addAddress($to);
            $this->mail->Subject = $subject;
            $this->mail->Body = $body;
            $this->mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Error al enviar correo: " . $this->mail->ErrorInfo);
            return false;
        }
    }
}
