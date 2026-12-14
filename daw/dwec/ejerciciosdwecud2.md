> Versión web con la teoría y el resto de la materia: [https://daw.easycode.es/ejerciciosdwecud2.php](https://daw.easycode.es/ejerciciosdwecud2.php)

# Ejercicios Tema 2

## Parte 1



### 1. Pide la edad y si es mayor de edad imprime un mensaje: Puede votar. Incluye un control para controlar que sean números lo que se introducen.

#### Código:


    <!DOCTYPE html>
    <html lang="es">

    <head>
        <title>U2E1</title>
        <meta charset="utf-8" />
    </head>

    <body>
        <script>
            var edad = prompt("Introduce tu edad");

            if (Number(edad) == edad) {

                if (edad > 18) {

                    document.write("Puedes votar");
                }
            }

            else {

                alert("Introduce un numero válido");
            }

        </script>
    </body>

    </html>





### 2. Pide la edad. Comprueba que está en el rango entre 1 y 150 años. Si no es así muestra un mensaje indicándolo. Incluye un control para controlar que sean números lo que se introducen.

#### Código:


    <!DOCTYPE html>
    <html lang="es">

    <head>
        <title>U2E2</title>
        <meta charset="utf-8" />
    </head>

    <body>

        <script>
            var i = 0;
            do {
                i = 0;
                var edad = prompt("Introduce tu edad");

                if (Number(edad) == edad) {

                    if (edad < 1 || edad > 150) {

                        alert("Error en la edad");
                        i = 1;
                    }

                    else {

                        document.write("Correcto. Puedes votar.")
                    }
                }

                else {

                    alert("Introduce un número valido");
                    i = 1;
                }

            } while (i == 1);

        </script>
    </body>

    </html>





### 3. Pide una hora (número entero entre 0 y 23). Si está entre 0 y 12 muestra “Buenos días”, en caso contrario “Buenas tardes”. Utiliza el operador ?. Incluye un control para controlar que sean números lo que se introducen.

#### Código: Nota: El mes se debe introducir como texto.


    <!DOCTYPE html>
    <html lang="es">

    <head>
        <title>U2E2</title>
        <meta charset="utf-8" />
    </head>

    <body>

        <script>
            var i = 0;
            do {
                i = 0;
                var edad = prompt("Introduce tu edad");

                if (Number(edad) == edad) {

                    if (edad < 1 || edad > 150) {

                        alert("Error en la edad");
                        i = 1;
                    }

                    else {

                        document.write("Correcto. Puedes votar.")
                    }
                }

                else {

                    alert("Introduce un número valido");
                    i = 1;
                }

            } while (i == 1);

        </script>
    </body>

    </html>





### 4. Pide una nota (número). Muestra su nota en modo texto (Muy deficiente, insuficiente, suficiente, bien, notable, sobresaliente). Incluye un control para controlar que sean números lo que se introducen. Haz que se repitan los prompt hasta que el usuario indique que no quiere continuar.


    <!DOCTYPE html>
    <html lang="es">

    <head>
        <title>U2E4</title>
        <meta charset="utf-8" />
    </head>

    <body>

        <script>
            do {
                var nota = prompt("Introduce tu nota");

                if (Number(nota) == nota) {

                    if (nota > 0 && nota <= 10) {
                        if (nota < 3) {
                            alert("Muy deficiente");
                        }
                        else if (nota < 5) {
                            alert("Insuficiete");
                        }
                        else if (nota < 6) {
                            alert("Suficiente");
                        }
                        else if (nota < 7) {
                            alert("Bien");
                        }
                        else if (nota < 9) {
                            alert("Notable"); 5
                        }
                        else if (nota >= 9) {
                            alert("Sobresaliente");
                        }
                    }

                    else {
                        alert("Nota erronea");
                    }
                }

                else {

                    if (nota != undefined) {    //No es Undefined cuando se pulsa aceptar.
                        alert("Introduce un numero valido");
                    }
                }

            } while (nota != undefined);    //Undefined es cuando se pulsa Cancelar.

        </script>
    </body>

    </html>





### 5. Pide un número del 1 al 10 y saca su tabla de multiplicar dos veces. Una del 1 al 10 utilizando bucle while y otra del 10 al 1 utilizando bucle for. Por ejemplo si se teclea un 5, la salida puede ser : 5 x 1 = 5 5 x 2 = 10 ….. 5 x 10 = 50 5 x 9 = 45 …..Incluye un control para controlar que sean números lo que se introducen. Haz que se repitan los prompt hasta que el usuario indique que no quiere continuar.

#### Código:


    <!DOCTYPE html>
    <html lang="es">

    <head>
        <title>U2E5</title>
        <meta charset="utf-8" />
    </head>

    <body>

        <script>
            do {
                var numero = prompt("Introduce un numero del 1 al 10");
                if (Number(numero) == numero) { //Si es un número.
                    if (numero > 0 && numero <= 10) {
                        document.write("Tabla del " + numero);
                        document.write("<hr>");
                        var cont = 1;
                        var res = 0;
                        while (cont <= 10) {
                            res = numero * cont;
                            document.write(numero + " x " + cont + " = " + res + "<br>");
                            cont++;
                        }
                        document.write("<hr>");
                        for (cont = 10; cont > 0; cont--) {
                            res = numero * cont;
                            document.write(numero + " x " + cont + " = " + res + "<br>");
                        }
                    }
                    else {
                        document.write("numero erroneo");
                    }
                }
                //Si no es un número comprueba si se pulsó cancelar.
                else {
                    if (numero != undefined) {  //Si no es undefined significa que no pulsó cancelar.
                        alert("Introduce un numero valido");
                    }
                }
                document.write("<hr>");
            } while (numero != undefined);  //Cuando sea undefined significa que pulsó cancelar y sale del bucle.
        </script>
    </body>

    </html>





### 6. Pide cadenas de texto con prompt hasta que se pulse “cancelar”. Al salir con “cancelar” se mostrará una cadena que sea la suma todo lo introducido. Entre cadena y cadena deberá aparecer “-”. Ejemplo : Si tecleo “jose” y “luis” el resultado será “jose-luis”.

#### Código:


    <!DOCTYPE html>
    <html lang="es">

    <head>
            <title>U2E7</title>
            <meta charset="utf-8" />
    </head>

    <body>

            <script>
                    var resultado = "";
                    do {
                            var cadena = prompt("Introduce una cadena");
                            if (resultado == "") {
                                    resultado = resultado + cadena;
                            }
                            else {
                                    resultado = resultado + "-" + cadena;
                            }
                    } while (confirm("Desea seguir?"));
                    document.write(resultado);
            </script>
    </body>

    </html>





### 7. Pide números con prompt hasta que se pulse “cancelar”. Si no es un número deberá indicarse y seguir pidiendo números. Al salir con “cancelar” deberá indicarse la suma total de los números introducidos. Haz que se repitan los prompt hasta que el usuario indique que no quiere continuar.

#### Código:


    <!DOCTYPE html>
    <html lang="es">

    <head>
        <title>U2E8</title>
        <meta charset="utf-8" />
    </head>

    <body>

        <script>
            var suma = 0;
            do {
                var numero = prompt("Introduce un numero");
                if (Number(numero) == numero) {
                    numero = Number(numero);
                    suma = suma + numero;
                }
                else {
                    if (numero != undefined) {
                        alert(numero + " No es un numero");
                    }
                }
            } while (numero != undefined);
            document.write(suma);
        </script>
    </body>

    </html>





### 8. Realizar una página con un script que calcule el valor de la letra de un número de identificación fiscal (NIF). El algoritmo es el siguiente : - Comprobar que el número está entre 0 y 99999999 - Calcula el resto de la división entera entre el número de DNI y el número 23. - Si el resto de división es 0 la letra es T, si es 1 la letra es R.... El orden de las letras de 0 a 22 es : T, R, W, A, G, M, Y, F, P, D, X, B, N, J, Z, S, Q, V, H, L, C, K, E - Si no es un número deberá indicarse y volver a preguntar. - Deberá de repetirse el proceso hasta que el usuario indique que no quiere continuar. (No se utilizarán arrays por ahora para resolver el problema propuesto)

#### Código:


    <!DOCTYPE html>
    <html lang="es">

    <head>
        <title>U2E10</title>
        <meta charset="utf-8" />
    </head>

    <body>

        <script>
            var resto = 0;
            var letra = "";
            do {
                var numero = prompt("Introduce tu dni");
                if (Number(numero) == numero) {
                    numero = Number(numero);
                    if (numero >= 0 && numero <= 99999999) {
                        resto = numero % 23;
                        switch (resto) {
                            case 0:
                                letra = "T";
                                break;
                            case 1:
                                letra = "R";
                                break;
                            case 2:
                                letra = "W";
                                break;
                            case 3:
                                letra = "A";
                                break;
                            case 4:
                                letra = "G";
                                break;
                            case 5:
                                letra = "M";
                                break;
                            case 6:
                                letra = "Y";
                                break;
                            case 7:
                                letra = "F";
                                break;
                            case 8:
                                letra = "P";
                                break;
                            case 9:
                                letra = "D";
                                break;
                            case 10:
                                letra = "X";
                                break;
                            case 11:
                                letra = "B";
                                break;
                            case 12:
                                letra = "N";
                                break;
                            case 13:
                                letra = "J";
                                break;
                            case 14:
                                letra = "Z";
                                break;
                            case 15:
                                letra = "S";
                                break;
                            case 16:
                                letra = "Q";
                                break;
                            case 17:
                                letra = "V";
                                break;
                            case 18:
                                letra = "H";
                                break;
                            case 19:
                                letra = "L";
                                break;
                            case 20:
                                letra = "C";
                                break;
                            case 21:
                                letra = "K";
                                break;
                            case 22:
                                letra = "E";
                                break;
                            default:
                                alert("Numero erroneo");
                        }
                    }
                    document.write("Numero: " + numero + ", Letra: " + letra + "<br>");
                }
                else {
                    if (numero != undefined) {
                        alert(numero + " No es un numero");
                    }
                }
            } while (numero != undefined);
        </script>
    </body>

    </html>





### 9. Haz un script que escriba una pirámide del 1 al 30 de la siguiente forma :

    1
    22
    333
    4444
    55555
    666666
    .......

#### Código:


    <!DOCTYPE html>
    <html lang="es">

    <head>
        <title>U2E11</title>
        <meta charset="utf-8" />
    </head>

    <body>

        <script>
            var i, rep;
            for (i = 1; i <= 30; i++) {
                for (rep = 0; rep < i; rep++) {
                    document.write(i);
                }
                document.write("<br>");
            }
        </script>
    </body>

    </html>





### 10. Modifica el script anterior para que, en vez de hasta 30, el usuario indique el número hasta donde se realizará la pirámide (no mayor de 50).

#### Código:


    <!DOCTYPE html>
    <html lang="es">

    <head>
        <title>U2E12</title>
        <meta charset="utf-8" />
    </head>

    <body>

        <script>
            do {
                document.write("<hr>");
                var i;
                var numrep = prompt("Introduce Número de escalones de la pirámide: De 1 a 50");
                if (Number(numrep) == numrep) {
                    if (numrep > 0 && numrep <= 50) {
                        var rep = 0;
                        for (i = 0; i <= numrep; i++) {
                            for (rep = 0; rep < i; rep++) {
                                document.write(i);
                            }
                            document.write("<br>");
                        }
                    } else {
                        alert("Introduce un numero valido");
                    }
                } else {
                    if (numrep != undefined) {
                        alert("Introduce un valor correcto");
                    }
                }
            } while (numrep != undefined);
        </script>
    </body>

    </html>





### 11. Haz un script que escriba una pirámide inversa de los números del 1 al número que indique el usuario de la siguiente forma : (suponiendo que indica 30)

    303030303030303030303030303030303030303030303030303030303030
    2929292929292929292929292929292929292929292929292929292929
    28282828282828282828282828282828282828282828282828282828
    .....
    333
    22
    1
           

#### Código:


    <!DOCTYPE html>
    <html lang="es">

    <head>
        <title>U2E13</title>
        <meta charset="utf-8" />
    </head>

    <body>

        <script>
            do {
                document.write("<hr>");
                var i;
                var numrep = prompt("Introduce numero de repeticiones");
                if (Number(numrep) == numrep) {
                    if (numrep > 0 && numrep <= 50) {
                        var rep = 0;
                        for (i = numrep; i >= 1; i--) {
                            for (rep = i; rep >= 1; rep--) {
                                document.write(i);
                            }
                            document.write("<br>");
                        }
                    } else {
                        alert("Introduce un numero valido");
                    }
                } else {
                    if (numrep != undefined) {
                        alert("Introduce un valor correcto");
                    }
                }

            } while (numrep != undefined);
        </script>
    </body>

    </html>





### 12. Realiza script que genera la pirámide siguiente de los números del 1 al número que indique el usuario (no mayor de 50) :

    1
    12
    123
    1234
    12345
    123456
    ......
           

#### Código:


    <!DOCTYPE html>
    <html lang="es">

    <head>
        <title>U2E14</title>
        <meta charset="utf-8" />
    </head>

    <body>

        <script>
            do {
                document.write("<hr>");
                var i;
                var numrep = prompt("Introduce numero de repeticiones");
                if (Number(numrep) == numrep) {
                    if (numrep > 0 && numrep <= 50) {
                        var rep = 0;
                        for (i = 0; i <= numrep; i++) {
                            for (rep = 1; rep <= i; rep++) {
                                document.write(rep);
                            }
                            document.write("<br>");
                        }
                    } else {
                        alert("Introduce un numero valido");
                    }
                } else {
                    if (numrep != undefined) {
                        alert("Introduce un valor correcto");
                    }
                }

            } while (numrep != undefined);
        </script>
    </body>

    </html>





### 13. Realiza un script que escriba los números del 1 al 500, que indique cuales son múltiplos de 4 y de 9 y que cada 5 líneas muestre una línea. Por ejemplo :

    1
    2
    3
    4 (Múltiplo de 4)
    5
    6
    7
    8 (Múltiplo de 4)
    9 (Múltiplo de 9)
    10
    -
    Puedes modificar la presentación de la lista.

#### Código:


    <!DOCTYPE html>
    <html lang="es">

    <head>
        <title>U2E15</title>
        <meta charset="utf-8" />
    </head>

    <body>

        <script>
            document.write("<hr>");
            var i;
            var j = 500;
            var rep = 0;
            for (i = 1; i <= j; i++) {
                document.write(i);
                if (i % 4 == 0) {
                    document.write(" (Multiplo de 4)");
                }
                if (i % 9 == 0) {
                    document.write(" (Multiplo de 9)");
                }
                document.write("<br>");
                if (i % 5 == 0) {
                    document.write("<hr>");
                }
            }
        </script>
    </body>

    </html>

  
  





### 14. Realiza un script que pida número de filas y columnas y escriba una tabla. Dentro cada una de las celdas deberá escribirse un número consecutivo en orden descendente. Si, por ejemplo, la tabla es de 7x5 los números irán del 35 al 1.

#### Código:


    <!DOCTYPE html>
    <html lang="es">

    <head>
        <title>U2EAvanzados1</title>
        <meta charset="utf-8" />
    </head>

    <body>

        <script>
            var i;
            var j;
            var filas = Number(prompt("Introduce numero de filas"));
            var colum = Number(prompt("Introduce numero de columnas"));
            var res = filas * colum;
            document.write("<table border=\"1\">");
            for (i = 0; i < filas; i++) {
                document.write("<tr>");

                for (j = 0; j < colum; j++) {
                    document.write("<td>");
                    document.write(res);
                    res--;
                    document.write("</td>");
                }
                document.write("</tr>");
            }
            document.write("</table>");
        </script>
    </body>

    </html>





### 15. Realiza un script que pida un número de filas y columnas y el modelo de tabla deseado. Deberá dibujarse una tabla con unas características distintas según el modelo :  . Modelo 1 : Pintar las filas impares con un color distinto. . Modelo 2 : Pintar las celdas no consecutivas en forma de tablero de ajedrez. No deberán existir dos celdas consecutivas con el mismo color. . Modelo 3 : Pedir un texto para el encabezado de la tabla y realizar el modelo 1 con ese encabezado. . Modelo 4 : Pedir un texto para el encabezado de la tabla y realizar el modelo 2 con ese encabezado.  Nota : En este ejercicio se intentará utilizar el código del modelo 1 y 2 para realizar el 3 y 4. Es decir, el modelo 1 y 3 se realizarán en el mismo código. El modelo 2 y 4 tambien. Puedes intentar realizar los 4 modelos con el mismo código.

#### Código:


    <!DOCTYPE html>
    <html lang="es">

    <head>
        <title>U2EAvanzadosV2</title>
        <meta charset="utf-8" />
        <link rel="stylesheet" type="text/css" href="../../../ejerjavascript/ejerciciosud2/avanzados1/Avanzados2.css" />
        <style>
            .impares {
                background-color: yellow;
            }

            .ajedrez {
                background-color: black;
            }
        </style>
    </head>

    <body>

        <script>
            var i;
            var j;
            var filas = Number(prompt("Introduce numero de filas"));
            var colum = Number(prompt("Introduce numero de columnas"));
            var modelo = prompt("Introduce numero de modelo: 1 - 4");
            var res = filas * colum;
            var contfilas = 0;

            if (modelo == 1 || modelo == 3) {
                if (modelo == 3) {
                    var encabezado = prompt("Encabezado de la pagina");
                    document.write("<h1>" + encabezado + "</h1>");
                }

                document.write("<table border=\"1\">");
                for (i = 0; i < filas; i++) {

                    if (i % 2 != 0) {
                        document.write("<tr class=\"impares\">");
                        //document.getElementById('impar').style.backgroundColor='yellow';
                    }
                    else {
                        document.write("<tr>");
                    }

                    for (j = 0; j < colum; j++) {
                        document.write("<td>");
                        document.write(res);
                        res--;
                        document.write("</td>");
                    }
                    document.write("</tr>");
                }
                document.write("</table>");
            }
            if (modelo == 2 || modelo == 4) {
                if (modelo == 4) {
                    var encabezado = prompt("Encabezado de la pagina");
                    document.write("<h1>" + encabezado + "</h1>");
                }
                document.write("<table border=\"1\">");
                for (i = 0; i < filas; i++) {
                    document.write("<tr>");
                    contfilas++;


                    for (j = 0; j < colum; j++) {


                        if (colum % 2 != 0) {
                            if (res % 2 == 0) {
                                document.write("<td class=\"ajedrez\">");
                            }
                            else {
                                document.write("<td>")
                            }
                            document.write(res);
                        }
                        else {

                            if (contfilas % 2 == 0) {
                                if (res % 2 != 0) {
                                    document.write("class=\"ajedrez\">");
                                }
                                else {
                                    document.write(">")
                                }
                                document.write(res);
                            }
                            else {
                                if (res % 2 == 0) {
                                    document.write("class=\"ajedrez\">");
                                }
                                else {
                                    document.write(">")
                                }
                                document.write(res);
                            }
                        }
                        res--;
                        document.write("</td>");
                    }
                    document.write("</tr>");
                }
                document.write("</table>");
            }
        </script>
    </body>

    </html>





### 16. Realiza un script para jugar a adivinar números (del 1 al 1000)  -Versión 1 : El usuario piensa un número y el programa intentara adivinarlo. Para ello mostrará el número que cree que ha pensado el usuario y el usuario indicará si es mayor o menor. El sistema adivinará siempre el número. -Versión 2 : El sistema piensa un número y el usuario trata de adivinarlo. El usuario teclea el número que cree que ha pensado el sistema y el programa contestará si el número pensado es mayor o menor que el número indicado. En cualquier momento el usuario puede cancelar el juego.  -Sobre el juego : Para adivinar un número en un intervalo se puede utilizar el método de la búsqueda dicotómica. Si el intervalo a buscar está entre 1 y 1000, se calcula la media entre los dos números (1 + 1000) / 2 . Debemos quedarnos con la parte entera, por supuesto. En este caso : 500 . a = Math.floor( ( 1 + 1000 ) / 2 ) == Redondea al entero inferior. (como quitar los decimales para números positivos).  Si nos dicen que el número es mayor buscamos entre 501 y 1000 y si es menor entre 1 y 499 de forma dicotómica. Así hasta que se adivina el número, ya que llega un momento, si no se adivina antes, en que el intervalo inferior y el superior son iguales, llegando así al final de la búsqueda.  Para que el sistema “piense” un número hay una función : a = Math.random(); // devuelve un número entre 0 y 1. // Para que devuelva un número entre 1 y 100 aplicamos la siguiente fórmula : ¿ o no ?. Math.floor((Math.random() \* 100) + 1);

#### Código:


    <!DOCTYPE html>
    <html lang="es">

    <head>
        <title>U2Avanzados 3</title>
        <meta charset="utf-8" />
    </head>

    <body>

        <script>
            var modelo = prompt("Que modelo quieres? 1 - 2");
            if (modelo == 1) {
                var a = 1;
                var b = 500;
                var c = 1000;

                alert("Piensa un número entre 1 y 1000");
                do {
                    var resp = prompt("El numero es mayor o menor o igual que " + b);
                    if (resp == "mayor") {
                        a = b;
                        b = Math.floor((b + c) / 2);
                    }
                    if (resp == "menor") {
                        c = b;
                        b = Math.floor((a + b) / 2);
                    }
                } while ((resp != "igual") && (resp != undefined));
                document.write("El numero es " + b);
            }
            if (modelo == 2) {
                alert("Voy a pensar un numero entre 1 y 1000");
                var num = Math.floor((Math.random() * 100) + 1);
                do {
                    var prueba = Number(prompt("Introduce un número a ver si aciertas"));
                    if (num == prueba) {
                        document.write("Acertaste. El número es " + num);
                    }
                    else {
                        if (num > prueba) {
                            alert("Tu numero es menor");
                        }
                        else {
                            alert("Tu numero es mayor");
                        }
                    }
                } while (num != prueba);
            }

        </script>
    </body>

    </html>
