<?php 

$conexion=mysqli_connect("localhost","sonia","papallona","prova");
$consulta="select * from alumnos  where curso='$_REQUEST[operacion]'";

$registros=mysqli_query($conexion,$consulta);
if($reg=mysqli_fetch_array($registros)){
	$numregistros=mysqli_num_rows($registros);
	for($i=0;$i<$numregistros;$i++){
		//enviar mail
		 echo "voy a borrar... a:".$reg['nombre'];
		 $mensaje="Lo sentimos su curso se ha anulado...";
		 $asunto="Anulación de su Curso:".$_REQUEST['operacion'];
		 $correo=$reg['email']; 	

		 mail($correo,$asunto,$mensaje);
		$reg=mysqli_fetch_array($registros);
	}
	//borraré los registros
	$consulta="delete from alumnos where curso='$_REQUEST[operacion]'";
	mysqli_query($conexion,$consulta);
	echo "Se han borrado de manera exitosa...";
    }
else{ echo "No hay alumnos inscritos";
     
       }

mysqli_close($conexion);

 ?>