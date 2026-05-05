<?php

namespace models;

use PDO;
use PDOException;

class Conexion
{
    private static string $user = 'root';
    private static string $pass = '';
    private static string $host = 'localhost';
    private static string $dbname = 'sigrep';
    private static ?PDO $conexion = null;

    public static function conector(): ?PDO
    {
        if (self::$conexion === null) {
            $dsn = "mysql:host=" . self::$host . ";dbname=" . self::$dbname . ";charset=utf8mb4";

            try {
                self::$conexion = new PDO($dsn, self::$user, self::$pass, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                return null;
            }
        }

        return self::$conexion;
    }
}
