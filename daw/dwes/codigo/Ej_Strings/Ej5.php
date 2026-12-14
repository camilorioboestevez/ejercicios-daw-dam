<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Ej 5 devuelve un array asociativo con el numero de veces que se repite la vocal</title>
</head>
<body>
	<?php
	/*5. Modifica el programa anterior para que tenga una función que reciba una cadena y devuelva un array asociativo con el número de veces que aparece cada vocal.*/
	
	if ( !empty($_POST['texto'])) {

	function cuentaletra($cadena){

		$longitud = strlen($cadena);
		$conta = 0;
		$conte = 0;
		$conti = 0;
		$conto = 0;
		$contu = 0;

		$cadena_mayus = strtoupper($cadena);

		for($i=0; $i < $longitud; $i++){

			$caracter = $cadena_mayus[$i];

			if($caracter == "A"){

				$conta ++;
			}
			else if($caracter == "E"){

				$conte++;
			}
			else if($caracter == "I"){

				$conti++;
			}
			else if($caracter == "O"){

				$conto++;
			}
			else if($caracter == "U"){

				$contu++;
			}
		}

		$devuelve = array("A" => $conta, "E" => $conte, "I" => $conti, "O" => $conto, "U" => $contu);
		
		return $devuelve;
	}

	$cadena1 = $_POST["texto"];
	

	$serepite = cuentaletra($cadena1);

	var_dump($serepite);
	}
	?>

<form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST">
  
    <h2>Escribe un texto</h2>

    <table>
        <tr><td>Texto: </td><td><input type="text" name="texto" required/></td></tr>
   
        <tr><td colspan="2"><input type="submit" value="Enviar"/></td></tr>
    </table>

</form>

</body>
</html>