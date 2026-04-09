<?php
header("Content-Type: text/xml");

$conexion = new mysqli("localhost", "root", "", "alum");

if ($conexion->connect_error) {
    die("Error de conexión");
}

$sql = "SELECT * FROM alumnos";
$resultado = $conexion->query($sql);

$xml = new DOMDocument("1.0", "UTF-8");
$xml->formatOutput = true;

$raiz = $xml->createElement("alumnos");
$xml->appendChild($raiz);

while ($fila = $resultado->fetch_assoc()) {
    $alumno = $xml->createElement("alumno");

    $alumno->appendChild($xml->createElement("id", $fila["id"]));
    $alumno->appendChild($xml->createElement("nombre", $fila["nombre"]));
    $alumno->appendChild($xml->createElement("edad", $fila["edad"]));
    $alumno->appendChild($xml->createElement("carrera", $fila["carrera"]));

    $raiz->appendChild($alumno);
}

echo $xml->saveXML();

$conexion->close();
?>