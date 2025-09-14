<?php
$conn = new mysqli("localhost","root","","proyecto_senatic");
if($conn->connect_error){
    die("conexion fallida:".$conn->connect_error);
};