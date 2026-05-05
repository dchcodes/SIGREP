<?php
include("../models/conectar.php");

$search = $_GET['search'] ?? "";

if ($search !== "") {
	$conn = conectarDB();

	$stmt = $conn->prepare("SELECT rut_completo, planta, unidad, calidad FROM personal WHERE nombre = ?");
	$stmt->bind_param("s", $search);
	$stmt->execute();
	$stmt->bind_result($rut, $planta, $unidad, $calidad);

	if ($stmt->fetch()) {
		$resultado = [$rut, $planta, $unidad, $calidad];
	} else {
		$resultado = ["", "", "", ""]; // Si no se encuentra nada
	}

	echo json_encode($resultado);

	$stmt->close();
	$conn->close();
}
