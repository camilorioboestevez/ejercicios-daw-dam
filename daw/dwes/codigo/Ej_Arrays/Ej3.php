<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Arrays Ej3</title>
</head>
<body>
<?php
/*2. A partir del array anterior, crea una nueva función que cuente cuántas veces aparece determinado número en dicho array..*/
	
	function mas_habitantes($ciudades){
		
		$max = 0;
		
		foreach($ciudades as $nombre => $numero){

			if($numero >= $max){

				$max = $numero;
				$mayor = $nombre;
			}
		}
		return $mayor;
	}

	$ciudades = ["Marin" => 10000, "Cangas" => 14000, "Vigo" => 20000, "Santiago" => 30000];

	$ciudad = mas_habitantes($ciudades);

	echo "La ciudad de más habitantes es $ciudad";

?>
</body>
</html>