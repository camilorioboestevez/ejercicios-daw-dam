
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Formulario</title>
</head>
<body>


<?php


$base = $_GET["base"];

$altura = $_GET["altura"];

$area = (($base * $altura) / 2);

echo "El área es: $area";

?>


	
</body>
</html>