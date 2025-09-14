<?php
require_once "../../../config/conection.php";

$marca=$_POST["marca"];
$modelo=$_POST["modelo"];
$tipo_de_objeto_tecnologico=$_POST["tipo_de_objeto_tecnologico"];
$nombre_del_sistema=$_POST["nombre_del_sistema"];
$id=$_POST["id"];
$fecha_de_adquisicion=$_POST["fecha_de_adquisicion"];
$mantenimiento=$_POST["mantenimiento"];
$ubicacion_fisica=$_POST["ubicacion_fisica"];
$estado=$_POST["estado"];
$por_que=$_POST["por_que"];
$ubicacion_dentro_de_la_sede=$_POST["ubicacion_dentro_de_la_sede"];
$nombre_del_tecnico=$_POST["nombre_del_tecnico"];
$apellido_del_tecnico=$_POST["apellido_del_tecnico"];
$nombre_de_la_empresa=$_POST["nombre_de_la_empresa"];
$direccion_de_la_empresa=$_POST["direccion_de_la_empresa"];
$telefono_de_la_empresa=$_POST["telefono_de_la_empresa"];
$correo_de_la_empresa=$_POST["correo_de_la_empresa"];
$acta_de_mantenimiento=$_POST["acta_de_mantenimiento"];

// Agregar funcionalidad

echo $marca;
echo $modelo;
echo $tipo_de_objeto_tecnologico;
echo $nombre_del_sistema;
echo $id;
echo $fecha_de_adquisicion;
echo $mantenimiento;
echo $ubicacion_fisica;
echo $estado;
echo $por_que;
echo $ubicacion_dentro_de_la_sede;
echo $nombre_del_tecnico;
echo $apellido_del_tecnico;
echo $nombre_de_la_empresa;
echo $direccion_de_la_empresa;
echo $telefono_de_la_empresa;
echo $correo_de_la_empresa;
echo $acta_de_mantenimiento;

?>