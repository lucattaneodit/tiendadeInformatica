<?php
mysqli_report(MYSQLI_REPORT_OFF);
 
include("variables.php");
 
$conexion=@mysqli_connect($servidor,$usuario,$contrasenha,$bd)or die("problemas en la connexión");
 
echo "<p> Conexión satisfactoria!  </p>";
//   ESTE PEDAZO DE DE CODIGO EN GENERAL SIEMPRE ES ASI 
// MIRAR ESTO, NO PREGUNTAR ESTE TROZO A LA IA 
?>