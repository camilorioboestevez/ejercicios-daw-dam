<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Formulario3</title>
	<style>
	table{
		background-color: #DEEBB5;
		margin-left: 50px;
	}
	.rojo{
		color: red;
		margin-left: 70px;
	}
</style>
</head>
<body>
	<h1>Ejercicio 6 Formulario Fechas.</h1><hr>

<!--Modifica el ejercicio que mostraba la fecha en castellano, para que obtenga lo mismo a partir de un día, mes y año introducido por el usuario. Antes de mostrar la fecha, se debe comprobar que es correcta. Utiliza la misma página PHP para el formulario de introducción de datos y para mostrar la fecha obtenida en castellano.
	NOTA: Consulta las funciones checkdate y mktime en el manual de PHP.-->


	<?php
	
	//Si los campos día, mes y año No estan vacíos entonces:
	if ( !empty($_POST['dia']) && !empty($_POST['mes']) && !empty($_POST['ano'])) {

		//Recogemos los datos enviados por el formulario.
		$dia = $_POST["dia"];
		$mes = $_POST["mes"];
		$ano = $_POST["ano"];

		//Comprobamos que la fecha sea correcta.
		if(checkdate($mes, $dia, $ano)){
			//Pasamos los datos a formato Unix.
			$fecha = strtotime("$ano/$mes/$dia");			
			//Sacamos el día de la semana de esa fecha.
			$dianum = date('N',$fecha);

			//Según sea el dia, se obtiene el nombre.
			switch($dianum){
				case 1: $nombredia = "Lunes";
				break;
				case 2: $nombredia = "Martes";
				break;
				case 3: $nombredia = "Miércoles";
				break;
				case 4: $nombredia = "Jueves";
				break;
				case 5: $nombredia = "Viernes";
				break;
				case 6: $nombredia = "Sábado";
				break;
				case 7: $nombredia = "Domingo";
				break;
			}

			//Según sea el número de mes, se obtiene el nombre.
			switch($mes){
				case 1: $nombremes = "Enero";
				break;
				case 2: $nombremes = "Febrero";
				break;
				case 3: $nombremes = "Marzo";
				break;
				case 4: $nombremes = "Abril";
				break;
				case 5: $nombremes = "Mayo";
				break;
				case 6: $nombremes = "Junio";
				break;
				case 7: $nombremes = "Julio";
				break;
				case 8: $nombremes = "Agosto";
				break;
				case 9: $nombremes = "Septiembre";
				break;
				case 10: $nombremes = "Octubre";
				break;
				case 11: $nombremes = "Noviembre";
				break;
				case 12: $nombremes = "Diciembre";
				break;
			}

			//Imprimimos la fecha en español.
			echo "<h2>$nombredia $dia de $nombremes de $ano</h2>";
		}
		else{

			//Si la fecha no era correcta entonce mensaje de error
			echo "<h2 class='rojo'>Fecha Incorrecta.</h2>";
		}
		
		echo "<br>";
	}		

	else{

		//Mensaje que saldrá mientras no se pulse enviar en el formulario.
		echo "<h2>_____Introduce la fecha_____</h2>";
	}
	?>

	<!--Formulario para introducir los datos-->
	<!--En action le decimos que los datos se envían al mismo fichero--> 
	<form name="input" action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
		
		<!--Creamos una tabla para darle formato al formulario-->
		<table>	
			<tr>
				<!--En cada input, en value le decimos que conserve los datos.-->
				<td>Día:</td><td><input type="number" name="dia" value="<?php echo $_POST['dia'];?>"/></td>
			</tr>
			<tr>
				<td>Mes:</td><td><input type="number" name="mes" value="<?php echo $_POST['mes'];?>"/></td>
			</tr>
			<tr>
				<td>Año:</td><td><input type="number" name="ano" value="<?php echo $_POST['ano'];?>"/></td>
			</tr>
			<tr>
				<td colspan="2"><input type="submit" value="Enviar" name="enviar"/></td>
			</tr>
		</table>


		<?php

		//Si al darle a enviar hay una casilla de texto en blanco mostramos mensaje.
		if ( isset($_POST['enviar']) && empty($_POST['dia']) ){
			
			echo "<span class='rojo'> Debes introducir algún dia!!</span><br>";
		}

		if ( isset($_POST['enviar']) && empty($_POST['mes']) ){
			
			echo "<span class='rojo'> Debes introducir algún mes!!</span><br>";
		}

		if ( isset($_POST['enviar']) && empty($_POST['ano']) ){
			
			echo "<span class='rojo'> Debes introducir algún año!!</span><br>";
		}
		?>

	</form>

</body>
</html>