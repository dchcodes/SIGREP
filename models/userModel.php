<?php

namespace models;

require_once("conexion.php");

class userModel
{
    public function userSearch($user_name)
    {
        $stm = Conexion::conector()->prepare("SELECT * FROM users WHERE user_name = :A LIMIT 1");
        $stm->bindParam(":A", $user_name);
        $stm->execute();

        return $stm->fetch(\PDO::FETCH_ASSOC); // false si no existe
    }

    public function incrementFailedAttempts($user_name)
    {
        $stm = Conexion::conector()->prepare("UPDATE users SET intentos_fallidos = intentos_fallidos + 1 WHERE user_name = :user_name");
        $stm->bindParam(":user_name", $user_name);
        $stm->execute();
    }

    public function getFailedAttempts($user_name)
    {
        $stm = Conexion::conector()->prepare("SELECT intentos_fallidos FROM users WHERE user_name = :user_name");
        $stm->bindParam(":user_name", $user_name);
        $stm->execute();
        $result = $stm->fetch(\PDO::FETCH_ASSOC);

        return ($result) ? $result['intentos_fallidos'] : 0;
    }

    public function resetFailedAttempts($user_name)
    {
        $stm = Conexion::conector()->prepare("UPDATE users SET intentos_fallidos = 0 WHERE user_name = :user_name");
        $stm->bindParam(":user_name", $user_name);
        $stm->execute();
    }

    public function blockUser($user_name)
    {
        $stm = Conexion::conector()->prepare("UPDATE users SET bloqueado = 1 WHERE user_name = :user_name");
        $stm->bindParam(":user_name", $user_name);
        $stm->execute();
    }
}
