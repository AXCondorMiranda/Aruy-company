<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header("Content-Type: application/json");

// CONFIGURA ESTO CON LOS DATOS DE HOSTINGER
$host = "srv2058.hstgr.io";
$user = "u777631098_Xavier";
$password = "I$9cF=gD@Ati"; 
$database = "u777631098_Aruy_bd";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Error de conexión"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$nombre = $data["nombre"] ?? "";
$email = $data["email"] ?? "";
$telefono = $data["telefono"] ?? null;
$codigo_postal = $data["codigo_postal"] ?? null;
$descripcion = $data["descripcion"] ?? null;
$origen = $data["origen"] ?? "inline";
$acepto_politica = $data["acepto_politica"] ? 1 : 0;
if (empty($nombre) || empty($email) || empty($telefono)) {
    http_response_code(400);
    echo json_encode(["error" => "Campos obligatorios faltantes"]);
    exit;
}
$stmt = $conn->prepare("INSERT INTO leads 
(nombre, email, telefono, codigo_postal, descripcion, origen, acepto_politica) 
VALUES (?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param(
    "ssssssi",
    $nombre,
    $email,
    $telefono,
    $codigo_postal,
    $descripcion,
    $origen,
    $acepto_politica
);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Error al guardar"]);
}

$stmt->close();
$conn->close();
