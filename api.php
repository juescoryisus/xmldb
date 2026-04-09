<?php
// 1. Indicar tipo de respuesta
header("Content-Type: application/json");

// 2. Conexión a la BD
$conexion = new mysqli("localhost", "root", "", "alum");

if ($conexion->connect_error) {
    die("Error de conexión");
}

// 3. Consulta
$sql = "SELECT * FROM alumnos";
$resultado = $conexion->query($sql);

// 4. Convertir a arreglo
$datos = [];

while ($fila = $resultado->fetch_assoc()) {
    $datos[] = $fila;
}

// 5. Mostrar JSON
echo json_encode($datos);

// 6. Cerrar conexión
$conexion->close();
?>