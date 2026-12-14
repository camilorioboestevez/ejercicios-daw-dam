<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8"/>
  <title>Arrays Ej6</title>
</head>
<body>
<?php
/*11. Crea una matriz con el rango numérico que indique el usuario mediante un formulario.*/
  
  /*$matriz = range($inicio, $fin)
    Crea un array con un determinado rango alfanumérico*/



  $rango_inicio = $_POST["inicio"];
  $rango_fin = $_POST["fin"];

  $matriz = range($rango_inicio, $rango_fin);

  var_dump($matriz);

?>
</body>
</html>