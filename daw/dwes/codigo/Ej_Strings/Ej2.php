<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Ej 1 Devuelve la cadena al revés.</title>
</head>
<body>
	<?php
	/*2. Ayudándote de la función anterior, escribe un formulario que pida una palabra o número y te diga si es o no un palíndromo o un número capicúa.*/
	
	if ( !empty($_POST['texto'])) {


	function delreves($cadena){

		$longitud = strlen($cadena);

		for($i=0; $i < $longitud; $i++){

			$cadena_reves = $cadena[$i] . $cadena_reves;
		}
		return $cadena_reves;
	}

	$cadena1 = $_POST["texto"];

	$alreves = delreves($cadena1);

	if($cadena1 == $alreves){

		echo "El texto $cadena1 del reves es $alreves. Es un palíndromo o capicúa";
	}
	else{

		echo "El texto $cadena1 del reves es $alreves. No es un palíndromo ni capicúa";
	}

	//Se puede usar if(is_numeric($cadena1)) para ver si es de tipo numérico.
	}
	?>


<form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST">
  
    <h2>Escribe una palabra o un numero para ver si es un palíndromo o capicúa</h2>

    <table>
        <tr><td>Palabra: </td><td><input type="text" name="texto" required/></td></tr>
   
        <tr><td colspan="2"><input type="submit" value="Enviar"/></td></tr>
    </table>

</form>

</body>
</html>