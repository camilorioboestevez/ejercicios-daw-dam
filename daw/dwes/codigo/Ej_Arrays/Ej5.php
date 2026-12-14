<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Arrays Ej5</title>
</head>
<body>
<?php
/*5. Modifica el código anterior para encapsularlo dentro de una función: recibe los dos vectores a sumar y devuelve la suma de ambos.*/
	
	function suma_arrays($array1, $array2){
		//Longitud de los arrays
		$long_array1 = count($array1);
		$long_array2 = count($array2);
		//Si los dos arrays tienen el mismo tamaño
		if($long_array1 == $long_array2){
			
			for($i=0; $i < $long_array1; $i++){
				//Se declara un array nuevo para meter la suma.
				$suma[$i] = $array1[$i] + $array2[$i];
			}
			
			$devuelve = $suma;
		}
		else{

			$devuelve = 0;
			
		}	
		return $devuelve;
	}

	$arrayuno = [34,12,23,32,11];

	$arraydos = [12,54,77,14,5];
	//Llamada a la funcion.
	$suma_total = suma_arrays($arrayuno, $arraydos);

	//var_dump($suma_total);

	if(is_array($suma_total)){
		
		$long_array = count($suma_total);


		echo "<table border><tr><td>Array1</td><td>Array2</td><td>Suma</td></tr>";
		
		for($i=0; $i < $long_array; $i++){
			
			echo "<tr><td>$arrayuno[$i]</td><td>$arraydos[$i]</td><td>$suma_total[$i]</td></tr>";
		}
		echo "</table>";
	}
	else{

		echo "Los arrays no tienen el mismo tamaño";
	}

	//se puede usar tambien printr($array);
?>
</body>
</html>