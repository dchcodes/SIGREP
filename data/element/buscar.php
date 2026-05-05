<?php
include("../models/conectar.php");

$search = $_GET['search'] ?? "";

if ($search !== "") {
	$conn = conectarDB();

	$stmt = $conn->prepare("SELECT rut_completo FROM reemplazante WHERE nombre = ?");
	$stmt->bind_param("s", $search);
	$stmt->execute();
	$stmt->bind_result($rut_completo);

	if ($stmt->fetch()) {
		$resultado = [$rut_completo];
	} else {
		$resultado = [""]; // Si no se encuentra nada
	}

	echo json_encode($resultado);

	$stmt->close();
	$conn->close();
}
