<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Arrays Ej2</title>
</head>
<body>
<?php
/*12. Ordena el array..*/
	
	/*sort($matriz)
	Ordena un array*/

		
		for($i=0; $i<10; $i++){

			$num[$i] = rand(1,10);	
		}
		
		var_dump($num);

echo "<br>";

		sort($num);

		var_dump($num);
	
?>
</body>
</html>