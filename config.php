<?php
$mysqli = mysqli_connect("localhost", "lufer", "lufer1234", "landing");

if (!$mysqli) {
    die ("error al connectar ". mysqli_connect_error() );

}echo ("conexion exitosa");
?>