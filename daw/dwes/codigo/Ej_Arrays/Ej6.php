<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8"/>
  <title>Arrays Ej6</title>
</head>
<body>
<?php
/*6. Crea un programa en PHP que calcule la media de las notas contenidas en un array.*/
  
  $notas = array(5,2,8,6,9,5,4);

  $long_array = count($notas);

  for($i=0; $i<$long_array; $i++){

    $suma += $notas[$i];
  }

  $media = $suma / $long_array;

  $media = number_format($media, 2);

  echo "La media es: $media";

?>
</body>
</html>