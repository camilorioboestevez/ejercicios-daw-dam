<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8"/>
  <title>Arrays Ej10</title>
</head>
<body>
<?php

/*10. Crea una función que, utilizando las funciones de inserción y extracción de arrays, devuelva el array que se le pasa en sentido inverso. Crea dos opciones, una con pop y push y otra con shift y unshift.*/

  /*Funciones para añadir y eliminar elementos

    array_push($matriz, $valor)
      Inserta uno o más elementos al final del array
    $valor = array_pop($matriz)
      Extrae el último elemento del final del array*/
    

  
      $array1 = array(1,2,3,4,5,6,7,8);

      $longitud = count($array1);

      $creado = [];

      for($i = 0; $i < $longitud; $i++){

        $extraer = array_pop($array1);

        array_push($creado, $extraer);
      }

      var_dump($creado);

      echo "<br>";

      /*array_unshift($matriz, $valor)
      Inserta un elemento al principio del array
    $valor = array_shift($matriz)
      Extrae el primer elemento de un array*/

      $array2 = array(1,2,3,4,5,6,7,8);

      $longitud2 = count($array2);

      $creado2 = [];

      for($i = 0; $i < $longitud; $i++){

        $extraer2 = array_shift($array2);

        array_unshift($creado2, $extraer2);
      }

      var_dump($creado2);

?>
</body>
</html>