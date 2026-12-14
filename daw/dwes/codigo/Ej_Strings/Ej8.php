<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Ej 5 devuelve un array asociativo con el numero de veces que se repite la vocal</title>
</head>
<body>
	<?php
	/*8. Modifica el ejercicio anterior para que reciba de un formulario el texto en el que se debe realizar la sustitución, la cadena a buscar y la cadena por la que sustituirla.*/

//str_replace($txtBuscar, $txtRemplazar, $cadena[, $numero])	Cambia las ocurrencias de $txtBuscar en $cadena por $txtRemplazar (si se indica $numero, solo lo hace ese número de veces)

if ( !empty($_POST['texto']) || (!empty($_POST["cad_buscar"])) || (!empty($_POST["cad_cambiar"])) ) {

	$text = $_POST["texto"];
	$cad = $_POST["cad_buscar"];
	$cambiar = $_POST["cad_cambiar"];

	$salida = str_replace("$cad", "$cambiar", $text);

	echo "La cadena corregida es: $salida";
}
	?>

<form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST">
  
    <h2>Escribe un texto</h2>

    <table>
        <tr><td>Texto: </td><td><input type="text" name="texto" required/></td></tr>
        <tr><td>Texto buscar: </td><td><input type="text" name="cad_buscar" required/></td></tr>
        <tr><td>Texto reemplazar: </td><td><input type="text" name="cad_cambiar" required/></td></tr>
   
        <tr><td colspan="2"><input type="submit" value="Enviar"/></td></tr>
    </table>

</form>

</body>
</html>