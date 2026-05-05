<?php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sigrep');

/**
 * Retorna una conexión segura a la base de datos usando mysqli.
 *
 * @return mysqli
 */

function getDBConnection()
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $conn->set_charset('utf8mb4');
        return $conn;
    } catch (mysqli_sql_exception $e) {
        error_log("DB Error: " . $e->getMessage());
        die("Error al conectar con la base de datos.");
    }
}
