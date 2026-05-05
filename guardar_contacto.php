<?php

$conn = new mysqli("localhost","root","","aruy_db");

if ($conn->connect_error) {
    die("Error conexión: " . $conn->connect_error);
}

$nombre = $_POST['nombre'] ?? '';
$telefono = $_POST['telefono'] ?? '';
$correo = $_POST['correo'] ?? '';
$codigo_postal = $_POST['codigo_postal'] ?? '';

$direccion = $_POST['direccion'] ?? '';
$direccion_origen = $_POST['direccion_origen'] ?? '';
$direccion_destino = $_POST['direccion_destino'] ?? '';

$tipo_servicio = $_POST['tipo_servicio'] ?? '';
$fecha_servicio = $_POST['fecha_servicio'] ?? '';
$observaciones = $_POST['observaciones'] ?? '';

$descripcion = $_POST['descripcion'] ?? '';

$origen = $_POST['origen_formulario'] ?? '';
$pagina = $_POST['pagina_origen'] ?? '';

$stmt = $conn->prepare("
INSERT INTO leads
(nombre, telefono, correo, codigo_postal,
direccion, direccion_origen, direccion_destino,
tipo_servicio, fecha_servicio, observaciones,
descripcion, origen_formulario, pagina_origen)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
"sssssssssssss",
$nombre,
$telefono,
$correo,
$codigo_postal,
$direccion,
$direccion_origen,
$direccion_destino,
$tipo_servicio,
$fecha_servicio,
$observaciones,
$descripcion,
$origen,
$pagina
);

$stmt->execute();

echo "ok";

$stmt->close();
$conn->close();

?>