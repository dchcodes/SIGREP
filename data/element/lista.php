<?php
include("../models/conectar.php");

if (isset($_GET['term'])) {
    $term = $_GET['term'];
    $conn = conectarDB();

    $stmt = $conn->prepare("SELECT nombre FROM reemplazante WHERE nombre LIKE CONCAT('%', ?, '%')");
    $stmt->bind_param("s", $term);
    $stmt->execute();
    $resultado = $stmt->get_result();

    $nombres = [];
    while ($fila = $resultado->fetch_assoc()) {
        $nombres[] = $fila['nombre'];
    }

    echo json_encode($nombres);
    $stmt->close();
    $conn->close();
}
