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

<!--Modifica el ejercicio 6 de Ej_Formularios para que: 
	
	1. crea una función que devuelva una cadena de texto con la fecha en castellano, e introdúcela en un fichero externo. Después crea una página en PHP que incluya ese fichero y utilice la función para mostrar en pantalla la fecha obtenida.

	2. Escribe una función PHP que reciba un año y devuelva si es bisiesto. La regla dice que es año bisiesto cuando es divisible por cuatro (como 2016) y no lo es por 100, a no ser que lo sea también por 400.

	3. Utiliza la función anterior para escribir una función equivalente a checkdate. Es decir, que reciba un dia, mes y año y diga si es una fecha válida.

	4. Prueba las funciones anteriores con un formulario que pida la fecha a comprobar. Las funciones de fecha deben estar almacenadas en un archivo aparte.
-->


	<?php
	
	//Si los campos día, mes y año No estan vacíos entonces:
	if ( !empty($_POST['dia']) && !empty($_POST['mes']) && !empty($_POST['ano'])) {

		//Recogemos los datos enviados por el formulario.
		$dia = $_POST["dia"];
		$mes = $_POST["mes"];
		$ano = $_POST["ano"];

		//Añadimos el fichero donde estan las funciones
		require_once("funciones.inc.php");

		//Llamamos a la funcion comprueba_fecha
		$resultado = comprueba_fecha($mes,$dia,$ano);
		
		//Comprobamos que la fecha sea correcta.
		if($resultado){

			//Llamamos a la funcion devuelve_fecha. Devuelve un String.
			$fecha_castellano = devuelve_fecha($dia,$mes,$ano);

			echo "<h2>$fecha_castellano</h2>";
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