<?php
require_once "../../../config/conection.php";

$confirm_delete=$_POST["confirm_delete"];
$nombre_del_sistema=$_POST["nombre_del_sistema"];

echo "<h1>Eliminar funcionalidad</h1>";

// Agregar funcionalidad

echo $confirm_delete;
echo $nombre_del_sistema;