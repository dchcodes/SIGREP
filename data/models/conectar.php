<?php
function conectarDB()
{
   $host = "localhost";
   $usuario = "cho66450_admin_hbc";
   $clave = "hbc61606913.";
   $baseDatos = "cho66450_hbc";

   $conn = new mysqli($host, $usuario, $clave, $baseDatos);
   if ($conn->connect_error) {
      die("Conexión fallida: " . $conn->connect_error);
   }
   $conn->set_charset("utf8");
   return $conn;
}
