<?php
include_once '../modelos/mclase.php';
$datos = new Conexion();
$datos->Conectar();

$order = isset($_GET['order']) ? $_GET['order'] : 'id';
$dir = isset($_GET['dir']) ? $_GET['dir'] : 'DESC';

// Función de búsqueda
$condicion = "";
if (isset($_GET['buscar']) && $_GET['buscar'] != "") {
    $buscar = mysqli_real_escape_string($datos->getCon(), $_GET['buscar']);
    $condicion = "WHERE dni LIKE '%$buscar%' OR nombres LIKE '%$buscar%' OR apellidos LIKE '%$buscar%'";
}

echo "<table class='tabla-pacientes'>";
echo "<thead>";
echo "<tr>";
echo "<th><a href='?order=dni&dir=" . ($order == 'dni' && $dir == 'ASC' ? 'DESC' : 'ASC') . "'>DNI</a></th>";
echo "<th><a href='?order=nombres&dir=" . ($order == 'nombres' && $dir == 'ASC' ? 'DESC' : 'ASC') . "'>Nombres</a></th>";
echo "<th><a href='?order=apellidos&dir=" . ($order == 'apellidos' && $dir == 'ASC' ? 'DESC' : 'ASC') . "'>Apellidos</a></th>";
echo "<th><a href='?order=fecha_nacimiento&dir=" . ($order == 'fecha_nacimiento' && $dir == 'ASC' ? 'DESC' : 'ASC') . "'>Fecha de Nacimiento</a></th>";
echo "<th><a href='?order=sexo&dir=" . ($order == 'sexo' && $dir == 'ASC' ? 'DESC' : 'ASC') . "'>Sexo</a></th>";
echo "<th><a href='?order=telefono&dir=" . ($order == 'telefono' && $dir == 'ASC' ? 'DESC' : 'ASC') . "'>Teléfono</a></th>";
echo "<th><a href='?order=direccion&dir=" . ($order == 'direccion' && $dir == 'ASC' ? 'DESC' : 'ASC') . "'>Dirección</a></th>";
echo "</tr>";
echo "</thead>";

$sql = "SELECT dni, nombres, apellidos, fecha_nacimiento, sexo, telefono, direccion FROM pacientes $condicion ORDER BY $order $dir";
$datos->ListarPa($sql);

echo "</table>";
if (method_exists($datos, 'Cerrar')) $datos->Cerrar();
?>