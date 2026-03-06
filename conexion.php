<?php
$servidor = "localhost";
$usuario  = "root";
$password = "";
$base_datos = "techstore_db";

// Creamos la conexión y la guardamos en la variable $conexion
$conexion = mysqli_connect($servidor, $usuario, $password, $base_datos);

// Si falla, detenemos todo y mostramos el error
if (!$conexion) {
    die("Fallo la conexión: " . mysqli_connect_error());
}
?>