
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Formulario</title>
</head>
<body>


<?php


$nom = $_POST["nombre"];

$anos = $_POST["edad"];

echo "<h2>Datos del Usuario:</h2>";

echo "Nombre: $nom <br> Edad: $anos";

?>


	
</body>
</html>