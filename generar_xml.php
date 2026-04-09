<?php
// 1. Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "alum");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// 2. Consulta
$sql = "SELECT * FROM alumnos";
$resultado = $conexion->query($sql);

// 3. Crear XML
$xml = new DOMDocument("1.0", "UTF-8");
$xml->formatOutput = true;

// Nodo raíz
$raiz = $xml->createElement("alumnos");
$xml->appendChild($raiz);

// 4. Recorrer datos
while ($fila = $resultado->fetch_assoc()) {

    $alumno = $xml->createElement("alumno");

    $id = $xml->createElement("id", $fila["id"]);
    $nombre = $xml->createElement("nombre", $fila["nombre"]);
    $edad = $xml->createElement("edad", $fila["edad"]);
    $carrera = $xml->createElement("carrera", $fila["carrera"]);

    $alumno->appendChild($id);
    $alumno->appendChild($nombre);
    $alumno->appendChild($edad);
    $alumno->appendChild($carrera);

    $raiz->appendChild($alumno);
}

// 5. Guardar archivo XML
$xml->save("alumnos.xml");

echo "XML generado correctamente";

// Cerrar conexión
$conexion->close();
?>