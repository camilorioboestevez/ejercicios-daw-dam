<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Arrays Ej2</title>
</head>
<body>
<?php
/*2. A partir del array anterior, crea una nueva función que cuente cuántas veces aparece determinado número en dicho array..*/
	
	function aleatorios($numero){
		$cont = 0;
		
		for($i=0; $i<100; $i++){

			$num[$i] = rand(1,10);

			if($num[$i] == $numero){

				$cont++;
			}
		}
		return $cont;
	}

	$num = 6;
	$resultado = aleatorios($num);

	echo "El número $num se repite $resultado veces";

?>
</body>
</html>