<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Numero letras</title>
</head>
<body>
	<?php
	/*9. Implementa una aplicación web que reciba dos cadenas y devuelva el número de letras finales que coinciden entre ellas. Por ejemplo: si recibe madre y padre devuelve 4.*/

	if ( !empty($_POST['texto1']) || (!empty($_POST["texto2"])) ) {

	$text1 = $_POST["texto1"];
	$text2 = $_POST["texto2"];

	$longtext1 = strlen($text1);
	$longtext2 = strlen($text2);

	if($longtext1 <= $longtext2){
		
		$menor = $longtext1;
		$mayor = $longtext2;
	}
	else{
		$menor = $longtext2;
		$mayor = $longtext1;
	}

	$dif = $mayor - $menor;



	$cont = 0;
	$sumar = true;

	for($i=$mayor-1; $i>=$dif; $i--){
		if($sumar){

			if($text1[$i] == $text2[$i]){

				$cont++;
			}
		}else{
			$sumar = false;
		}
		
	}
	echo "Se repiten las ultimas $cont letras";
	}
	?>

<form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST">
  
    <h2>Escribe un texto</h2>

    <table>
        <tr><td>Texto 1: </td><td><input type="text" name="texto1" required/></td></tr>
        <tr><td>Texto 2: </td><td><input type="text" name="texto2" required/></td></tr>
   
        <tr><td colspan="2"><input type="submit" value="Enviar"/></td></tr>
    </table>

</form>

</body>
</html>