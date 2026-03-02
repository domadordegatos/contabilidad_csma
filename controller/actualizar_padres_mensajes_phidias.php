
<?php
session_start();
require_once "../model/conexion.php";
require_once "../model/gestion.php";
$conexion=conexion();

$obj= new gestion();

  $result=$obj->actualizar_padres_mensajes_phidias();
  echo $result;

 ?>