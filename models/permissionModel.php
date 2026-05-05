<?php

namespace models;

require_once("conexion.php");

class permissionModel
{

    public function getAllUsers()
    {
        $stm = Conexion::conector()->prepare("SELECT * FROM users");
        $stm->execute();
        return $stm->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getAdminModulos()
    {
        $stm = Conexion::conector()->prepare("SELECT id, nombre_modulo, descripcion FROM modulos_admin ORDER BY nombre_modulo");
        $stm->execute();
        return $stm->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getUserModulos()
    {
        $stm = Conexion::conector()->prepare("SELECT id, nombre_modulo, descripcion FROM modulos_user ORDER BY nombre_modulo");
        $stm->execute();
        return $stm->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getAdminModulosByUser($user_id)
    {
        $stm = Conexion::conector()->prepare("SELECT modulo_id FROM admin_modulos WHERE user_id = :user_id");
        $stm->execute(['user_id' => $user_id]);
        return $stm->fetchAll(\PDO::FETCH_COLUMN);
    }

    public function getUserModulosByUser($user_id)
    {
        $stm = Conexion::conector()->prepare("SELECT modulo_id FROM user_modulos WHERE user_id = :user_id");
        $stm->execute(['user_id' => $user_id]);
        return $stm->fetchAll(\PDO::FETCH_COLUMN);
    }

    public function updateAdminModulosUser($user_id, $modulos)
    {
        // Borrar actuales
        $stm = Conexion::conector()->prepare("DELETE FROM admin_modulos WHERE user_id = :user_id");
        $stm->execute(['user_id' => $user_id]);

        // Insertar nuevos
        $stmInsert = Conexion::conector()->prepare("INSERT INTO admin_modulos (user_id, modulo_id) VALUES (:user_id, :modulo_id)");
        foreach ($modulos as $modulo_id) {
            $stmInsert->execute(['user_id' => $user_id, 'modulo_id' => $modulo_id]);
        }
    }

    public function updateUserModulosUser($user_id, $modulos)
    {
        // Borrar actuales
        $stm = Conexion::conector()->prepare("DELETE FROM user_modulos WHERE user_id = :user_id");
        $stm->execute(['user_id' => $user_id]);

        // Insertar nuevos
        $stmInsert = Conexion::conector()->prepare("INSERT INTO user_modulos (user_id, modulo_id) VALUES (:user_id, :modulo_id)");
        foreach ($modulos as $modulo_id) {
            $stmInsert->execute(['user_id' => $user_id, 'modulo_id' => $modulo_id]);
        }
    }
}
