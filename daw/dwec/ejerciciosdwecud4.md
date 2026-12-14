> Versión web con la teoría y el resto de la materia: [https://daw.easycode.es/ejerciciosdwecud4.php](https://daw.easycode.es/ejerciciosdwecud4.php)

# Ejercicios Tema 4: funciones y arrays

Ejercicios resueltos de funciones (parámetros, valores por defecto y `arguments`), números aleatorios, fechas y arrays. Pulsa **Ejecutar** para probar cada solución. La teoría está en [Fundamentos de JavaScript](apuntesdwecfundamentos.php).



### 1. Realiza un bucle que pida un número hasta que el usuario pulse Cancelar. Comprueba que sea un número, asígnalo a una variable entera y después a una decimal, y muestra el resultado.

#### Código:


    <!DOCTYPE html>
    <html lang="es">

    <head>
        <title>1</title>
        <meta charset="utf-8" />
        <script>
    var tipoInt;
    var tipoFloat;
    do{
    var numero = Number(prompt("Introduce un número"));
    tipoInt = parseInt(numero);
    tipoFloat = parseFloat(numero);
    document.write("Número Int: "+tipoInt+"<br>");
    document.write("Número Float: "+tipoFloat+"<br>");
    }while(confirm("¿Quieres continuar?"));
    </script>
    </head>

    <body font-family="arial" font-size="14px">
        <!--1) Realiza un bucle pidiendo un número hasta que el usuario pulse cancelar. Controla que sea un número y
    asignalo a una variable entera y luego a una de tipo float. Muestra el resultado. -->
    </body>

    </html>





### 2. Crea una función que escriba la palabra «CAPITULO» dentro de una etiqueta \<h1\>.

#### Código:


    <!DOCTYPE html>
    <html lang="es">

    <head>
        <title>2</title>
        <meta charset="utf-8" />
        <script>
    function acheuno(texto){
        document.write("<h1>"+texto+"</h1>");
    }
    </script>
    </head>

    <body font-family="arial" font-size="14px">
        <!--2) Crea una función que escriba la palabra “CAPITULO” con el atributo <h1>. -->

        <script>
            acheuno("CAPITULO");
        </script>

    </body>
    </html>





### 3. Crea una función que devuelva el número PI con dos decimales. Usa la constante `Math.PI` de JavaScript.

#### Código:


    <!DOCTYPE html>
    <html lang="es">

    <head>
        <title>3</title>
        <meta charset="utf-8" />
        <script>
    function devuelvePi(){
        var devolver = (Math.PI).toFixed(2);
        return devolver;
    }
    </script>
    </head>

    <body font-family="arial" font-size="14px">
        <!--3) Crea una función que devuelva el número PI con dos decimales. Utiliza la variable PI que ya existe en
    javascript. -->

        <script>

            document.write(devuelvePi());

        </script>

    </body>
    </html>





### 4. Crea una función que reciba un número de DNI y devuelva su letra. Si el DNI tiene algún error, devolverá una cadena vacía.

#### Código:


    <!DOCTYPE html>
    <html lang="es">

    <head>
        <title>4</title>
        <meta charset="utf-8" />
        <script>
    function letradni(numero){
        var letras = "TRWAGMYFPDXBNJZSQVHLCKE";
        var letra = "";
        var car = "";
        //SI EL NÚMERO TIENE 8 CIFRAS
        if((numero > 9999999) && (numero < 100000000)){
            var indice = numero % 23;
            
            //COPIA EL CARACTER QUE ESTÁ EN LA POSICIÓN INDICE
            letra = letras.charAt(indice);
        
        }
        else{
            letra = 0;
        }
        
        return letra;
    }
    </script>
    </head>

    <body font-family="arial" font-size="14px">
        <!--4) Crea una función que reciba un parámetro, un dni, y devuelva la letra del mismo. Si el dni pasado tiene
    algún error devolverá “”. -->

        <script>

            var numero = Number(prompt("Introduce el número del dni"));

            var letra = letradni(numero);

            if(letra != 0){
                document.write("La letra es "+letra);
            }
            else{
                document.write("Número erróneo");
            }
            
        </script>

    </body>

    </html>

**Cómo se calcula la letra:** se divide el número entre 23 y el resto indica la posición en la cadena «TRWAGMYFPDXBNJZSQVHLCKE».





### 5. Crea una función que reciba un precio y lo devuelva con el IVA del 21 % incluido, con 2 decimales.

#### Código:


    <!DOCTYPE html>
    <html lang="es">

    <head>
        <title>5</title>
        <meta charset="utf-8" />
        <script>
    function masiva(precio){
        var salida = (precio + precio*21/100);
        salida = salida.toFixed(2);
        return salida;
    }
    </script>
    </head>

    <body font-family="arial" font-size="14px">
        <!--5) Crea una función que reciba un parámetro, un precio, y devuelva el precio con iva incluido, suponiendo
    que el iva es 21%. Deberá devolver el resultado con 2 decimales.. -->

        <script>

            
    var precio = Number(prompt("Introduce un precio"));

    var resultado = masiva(precio);
            
    document.write("Precio Sin Iva: "+precio);

    document.write("<br>Precio Más Iva: "+resultado);

        </script>


    </body>

    </html>





### 6. Crea una función que reciba dos parámetros, precio e IVA, y devuelva el precio con ese IVA, con 2 decimales.

#### Código:


    <!doctype html>
    <html>
    <head>
    <meta charset="utf-8">
    <title>Ejercicio 6</title>
    <script>
    function masiva(precio,iva){
        var salida = (precio + precio*iva/100);
        salida = salida.toFixed(2);
        return salida;
    }
    </script>
    </head>
    <!--6) Crea una función que reciba dos parámetros, precio e iva, y devuelva el precio con el iva indicado. Deberá
    devolver el resultado con 2 decimales.-->

        <script>

            var precio = Number(prompt("Introduce el precio"));
            var iva = 21;
            
            var resultado = masiva(precio,iva);

            document.write("Precio Sin Iva: "+precio);

            document.write("<br>Precio Más Iva: "+resultado);

        </script>

    <body>
    </body>
    </html>





### 7. Modifica la función anterior para que, si no se envía el segundo parámetro, el IVA por defecto sea del 10 %.

#### Código:


    <!doctype html>
    <html>
    <head>
    <meta charset="utf-8">
    <title>Ejercicio 7</title>
    <script>
    // JavaScript Documentfunction masiva(precio,iva){


    function masiva(precio,iva){
        if(iva==undefined){  //tambien con (typeof iva == 'undefined');
            iva = 10;   
        }
        
        // Otra forma sería                     iva = iva || 1.10;
        
        var salida = (precio + precio*iva/100);
        
        salida = salida.toFixed(2);
        return salida;
        
    }
    /*TAMBIÉN SE PUEDE HACER ASI

    function masiva(precio,iva='1.10'){
        var salida = (precio*iva);
        salida = salida.toFixed(2);
        return salida;
        
    }
    */
    </script>
    </head>
    <!--7) Modifica la función anterior de forma que si no se envía el segundo parámetro a la misma, el valor por
    defecto del iva sea del 10%.-->

        <script>

            var precio = Number(prompt("Introduce el precio"));
            var iva = Number(prompt("Introduce el iva"));
            
            if(iva > 0){
                var resultado = masiva(precio,iva);
            }
            else{
                var resultado = masiva(precio);
            }
            
            document.write("Precio Sin Iva: "+precio);

            document.write("<br>Precio Más Iva: "+resultado);

        </script>

    <body>
    </body>
    </html>





### 8. Crea una función que reciba una cadena y la devuelva al revés.

#### Código:


    <!doctype html>
    <html>
    <head>
    <meta charset="utf-8">
    <title>Ejercicio 8</title>
    <script>
    // JavaScript Documentfunction masiva(precio,iva){


    function voltear(cadena){
        var car = "";
        var salida = "";
        for(var i=0;i<cadena.length;i++){
            car = cadena.charAt(i);
            salida = car+salida;
        }
        return salida;
        
    }
    </script>
    </head>
    <!--8) Crea una función que reciba como parámetro una cadena y devuelva la misma cadena al revés.-->

        <script>

            var cadena = prompt("Intruduce un texto");
            
            var cadenareves = voltear(cadena);
                
            document.write("Cadana original: "+cadena+"<br>");
            document.write("Cadena al revés: "+cadenareves);
            
        </script>

    <body>
    </body>
    </html>





### 9. Crea una función que reciba una cadena que puede contener paréntesis y devuelva el texto que hay entre ellos. Si no hay paréntesis, devolverá una cadena vacía.

#### Código:


    <!doctype html>
    <html>
    <head>
    <meta charset="utf-8">
    <title>Ejercicio 9</title>
    <script>
    // JavaScript Document
    function parentesis(cadena){
        var salida="";
        var car="";
        var concat = false;
        
        for(var i=0;i<cadena.length;i++){
            
            car = cadena.charAt(i);
            
            if(car == ")"){
                concat = false;
            }
            
            if(concat){
                salida = salida + car;
            }
            
            if(car == "("){
                concat = true;
            }
        }
        return salida;
    }
    </script>
    </head>
    <!--9) Crea una función que reciba como parámetro una cadena, que puede contener paréntesis, y devuelva el
    texto que se encuentra entre los paréntesis (). Si no existen paréntesis devolverá “”..-->

        <script>

                var cadena = prompt("Intruduce un texto con algo entre paréntesis");
            
                var resultado = parentesis(cadena);
                
                document.write(resultado);
            
        </script>

    <body>
    </body>
    </html>





### 10. Crea una función que reciba una cadena y un número. Si el número es 1, devolverá lo que hay entre paréntesis; si es 2, lo que hay entre los signos \< y \>. Si no se indica el número, buscará entre paréntesis.

#### Código:


    <!doctype html>
    <html>
    <head>
    <meta charset="utf-8">
    <title>Ejercicio 10</title>
    <script>
    // JavaScript Document
    function parentesis(cadena, numero = 1) {
        var salida = "";
        var car = "";
        var concat = false;
        if (numero == 1) {

            for (var i = 0; i < cadena.length; i++) {

                car = cadena.charAt(i);

                if (car == ")") {
                    concat = false;
                }

                if (concat) {
                    salida = salida + car;
                }

                if (car == "(") {
                    concat = true;
                }
            }
        } else if (numero == 2) {
            for (var i = 0; i < cadena.length; i++) {

                car = cadena.charAt(i);

                if (car == ">") {
                    concat = false;
                }

                if (concat) {
                    salida = salida + car;
                }

                if (car == "<") {
                    concat = true;
                }
            }
        }
        return salida;
    }
    </script>
    </head>
    <!--10) Crea una función que reciba como parámetros una cadena y un número. Si el número es 1, devolverá la
    parte de la cadena que se encuentra entre paréntesis. Si el número es un 2, devolverá la parte de la cadena
    que se encuentra entre los signos < y >. Por defecto, si no se introduce el segundo parámetro, deberá buscar
    lo que se encuentre entre paréntesis..-->

        <script>

                var cadena = prompt("Intruduce un texto con algo entre paréntesis y algo entre < >");
                var num = Number(prompt("Introduce 1 o 2"));
            
                var resultado = parentesis(cadena,num);
                
                document.write(resultado);
            
        </script>

    <body>
    </body>
    </html>





### 11. Crea una función que genere un número entero aleatorio entre un mínimo y un máximo recibidos como parámetros. Por defecto, entre 1 y 100.

#### Código:


    <!doctype html>
    <html>
    <head>
    <meta charset="utf-8">
    <title>Ejercicio 11</title>
        <script>
    // JavaScript Document

    function aleatorio(min=1,max=100){
        var aleat = Math.round((Math.random() * (max-min))+min);
        return aleat;
    }
    </script>
    </head>
    <!--11) Crea una función que genere número entero aleatorio entre min y max, que serán pasados como
    parámetros. Por defecto min = 1 y max = 100. Podrás utilizar esta función en los siguientes ejercicios...-->

        <script>

            var minimo = Number(prompt("Introduce el mínimo"));
            var maximo = Number(prompt("Introduce el maximo"));
            
            var resultado = aleatorio(minimo,maximo);
            //var resultado = aleatorio(minimo);
            //var resultado = aleatorio();
                
            document.write(resultado);
            
        </script>

    <body>
    </body>
    </html>





### 12. Crea una función que reciba un objeto `Date` y un número de formato, y devuelva la fecha como texto: formato 1, «Martes, 12 de abril de 2015»; formato 2, «12 / 04 / 2015 18:14 h». Si no se indica formato, usará el 1.

#### Código:


    <!doctype html>
    <html>
    <head>
    <meta charset="utf-8">
    <title>Ejercicio 12</title>
    <script>
    // JavaScript Document

    function devuelvefecha(fecha,formato=1){
        var resultado = "";
        var dianum = fecha.getDay();
        var dialetras;
        switch(dianum){
            case 0:
                dialetras = "Domingo";
                break;
            case 1:
                dialetras = "Lunes";
                break;
            case 2:
                dialetras = "Martes";
                break;
            case 3:
                dialetras = "Miércoles";
                break;
            case 4:
                dialetras = "Jueves";
                break;
            case 5:
                dialetras = "Viernes";
                break;
            case 6:
                dialetras = "Sábado";
        }
        
        var mesnum = fecha.getMonth();
        var mesletras;
        switch(mesnum){
            case 0:
                mesletras = "Enero";
                break;
            case 1:
                mesletras = "Febrero";
                break;
            case 2:
                mesletras = "Marzo";
                break;
            case 3:
                mesletras = "Abril";
                break;
            case 4:
                mesletras = "Mayo";
                break;
            case 5:
                mesletras = "Junio";
                break;
            case 6:
                mesletras = "Julio";
                break;
            case 7:
                mesletras = "Agosto";
                break;
            case 8:
                mesletras = "Septiembre";
                break;
            case 9:
                mesletras = "Octubre";
                break;
            case 10:
                mesletras = "Noviembre";
                break;
            case 11:
                mesletras = "Diciembre";
                
        }
        
        if(formato == 2){
            resultado = (fecha.getDate()+" / "+(fecha.getMonth()+1)+" / "+fecha.getFullYear()+" "+fecha.getHours()+":"+fecha.getMinutes()+" h");
        }
        else{
            resultado = (dialetras+" "+fecha.getDate()+" de "+mesletras+" de "+fecha.getFullYear());
        }
        
        return resultado;
    }
    </script>
    </head>
    <!--12) Crea una función que reciba un objeto tipo Date y un parámetro y devuelva un string con la fecha en un
    formato u otro dependiendo del segundo parámetro. Si no se indica segundo parámetro devolverá el primer
    formato de fecha.
    Ejemplo de formato 1 : Martes, 12 de Abril de 2015
    Ejemplo de formato 2 : 12 / 04 / 2015 18:14 h.-->

        <script>

            var fecha = new Date();
            var elige = Number(prompt("Formato 1 o 2"));
            
            var resultado = devuelvefecha(fecha,elige);
        
            document.write(resultado);
            
        </script>

    <body>
    </body>
    </html>





### 13. Genera 100 números enteros aleatorios, sin repetir, entre 1 y 1000 y guárdalos en un array. Después ordénalos y muéstralos para comprobar que no hay repetidos.

#### Código:


    <!doctype html>
    <html>
    <head>
    <meta charset="utf-8">
    <title>Ejercicio 13</title>
    <script>
    // JavaScript Document

    function aleatorio(min=1,max=100){
        max += 1;
        var aleat = Math.floor((Math.random() * (max-min))+min);
        return aleat;
    }
    </script>
    </head>

    <body>
    <!--13) Genera 100 números enteros aleatorios no repetidos entre 1 y 1000 y guardarlos en array. Luego
    ordenalos y listalos para comprobar si están repetidos.--> 

        <script>
            
            var arraynum = new Array();
            var temp = 0;
            var copia = true;
            var j = 0;
            
            for(var i=0; i<100; i++){
                do{
                    j = 0;
                    copia = true;
                    temp = aleatorio(1,1000);
                    for(j=0; j<arraynum.length; j++){
                        if(temp == arraynum[j]){
                            copia = false;
                        }
                    }
                }while(copia == false); 
                arraynum[i] = temp;
            }
            arraynum.sort(function(a,b){return a-b});
            var cont = 0;
            for(var j=0; j<arraynum.length; j++){
                document.write("Numero "+cont+": "+arraynum[j]+"<br>");
            cont ++;
            }
            
            

            
        </script>
        

      
    </body>
    </html>





### 14. Crea una función que genere una contraseña aleatoria con la longitud que reciba como parámetro (8 caracteres por defecto), usando letras mayúsculas, minúsculas y dígitos.

#### Código:


    <!doctype html>
    <html>
    <head>
    <meta charset="utf-8">
    <title>Ejercicio 14</title>
    <script>
    // JavaScript Document

    function aleatorio(min=1,max=100){
        max += 1;
        var aleat = Math.floor((Math.random() * (max-min))+min);
        return aleat;
    }

    function aleaclave(num = 8){
        
        var clave = "";
        var caracter = "";
        var posicion = -1;
        
        var abcdario = ["a","b","c","d","e","f","g","h","i","j","k","l","m","n","o","p","q","r","s","t","u","v","w","x","y","z","A","B","C","D","E","F","G","H","I","J","K","L","M","N","O","P","Q","R","S","T","U","V","W","X","Y","Z",0,1,2,3,4,5,6,7,8,9];
        
        for(var i=0; i<num; i++){
            
            posicion = aleatorio(0,abcdario.length - 1);
            
            caracter = abcdario[posicion];

            clave = clave + caracter;
        }
        
        return clave;
        
    }
    </script>
    </head>

    <body>
    <!--14) Crea una función que genere una clave – password – de forma aleatoria. Se le pasará un parámetro que
    será la longitud de la clave deseada, por defecto será de 8 caracteres. Los caracteres válidos para generar la
    clave serán los alfabéticos, distinguiendo entre mayúsculas y minúsculas, y los dígitos del 0 al 9.-->

        <script>
            
            var caracteres = 12;
            
            var clave = aleaclave(caracteres);

            document.write(clave);

        </script>


    </body>
    </html>





### 15. Repite el ejercicio 10 pasando los argumentos como un array.

#### Código:


    <!doctype html>
    <html>
    <head>
    <meta charset="utf-8">
    <title>Ejercicio 15</title>
    <script>
    // JavaScript Document

    // JavaScript Document
    function parentesis(arrai) {
        var salida = "";
        var car = "";
        var concat = false;
         
        if (arrai[1] == 2) {
            
             for (var i = 0; i < arrai[0].length; i++) {

                car = arrai[0][i];

                if (car == ">") {
                    concat = false;
                }

                if (concat) {
                    salida = salida + car;
                }

                if (car == "<") {
                    concat = true;
                }
            }
        }
        
        else{

            for (var i = 0; i < arrai[0].length; i++) {

                car = arrai[0][i];

                if (car == ")") {
                    concat = false;
                }

                if (concat) {
                    salida = salida + car;
                }

                if (car == "(") {
                    concat = true;
                }
            }
        }
        return salida;
    }
    </script>
    </head>

    <body>

        <script>
        /*15) Realiza de nuevo el ejercicio 10 utilizando los argumentos como un array (arguments).*/
            
                var cadena = prompt("Intruduce un texto con algo entre paréntesis y algo entre < >");
                var num = Number(prompt("Introduce 1 o 2"));
            
                var arrai = [cadena,num];
            
                var resultado = parentesis(arrai);
                
                document.write(resultado);
        
        
        </script>

    </body>
    </html>





### 16. Crea una función que reciba un número con decimales y lo devuelva con 2 decimales. Reescribe la función del ejercicio 6 usando esta nueva función.

#### Código:


    <!doctype html>
    <html>
    <head>
    <meta charset="utf-8">
    <title>Ejercicio 16</title>
    <script>
    // JavaScript Document

    function dosdec(num){
        
        var salida = num.toFixed(2);
        return salida;
    }


    function masiva(precio,iva){
        var temp = (precio + precio*iva/100);
        var devolver = dosdec(temp);
        return devolver;
    }
    </script>
    </head>

    <body>

        <script>
            
            /*16) Realiza una función que reciba un número – que puede contener decimales – y lo devuelva con 2
    decimales. Reescribe la función del ejercicio 6 utilizando esta nueva función.*/
        
            var precio = Number(prompt("Introduce un número con decimales"));
            
            var iva = Number(prompt("Introduce el Iva"));
            
            var resultado = masiva(precio,iva);
            
            document.write("Precio Sin Iva: "+precio+"<br>Precio Con Iva: " +resultado);
        
        
        
        </script>

    </body>
    </html>





### 17. Añade al objeto `Array`, mediante `prototype`, un método que pase cada elemento a mayúsculas y dé la vuelta al array.

#### Código:


    <!doctype html>
    <html>
    <head>
    <meta charset="utf-8">
    <title>Ejercicio 17</title>
    </head>

    <body>

        <script>
        
            /*17) Crea una función en el objeto Array (prototype) que ponga al revés cada elemento del mismo y en
    mayúsculas*/
        
            var letras = new Array("a","b","c","d");
            
            Array.prototype.revesmayus = function(){
                for(var i=0;i<this.length;i++){
                    this[i] = this[i].toUpperCase();
                }
                this.reverse();
            }
            
            letras.revesmayus();
            
            var nombres = new Array("juan","carlos","pedro","Elías");
            
            nombres.revesmayus();
            
            for(var i=0; i< letras.length;i++){
                document.write(letras[i]+"<br>");
                document.write(nombres[i]+"<br>");
            }
            
        </script>



    </body>
    </html>





### 18. Comprueba si los paréntesis de una cadena están bien cerrados. Por ejemplo, «Jose ( luis (aragon) y ) seijo» es correcto, y «Jose ( luis )) aragon y (( seijo )» no. Usa un array al que añades un elemento con cada «(» y quitas uno con cada «)».

#### Código:


    <!doctype html>
    <html>
    <head>
    <meta charset="utf-8">
    <title>Ejercicio 18</title>
    </head>

    <body>


        <script>
            /*18) Crea un script que compruebe si los paréntesis introducidos en una cadena de texto son correctos.
        Ejemplo válido : Jose ( luis (aragon) y ) seijo
        Pero si tecleamos : Jose ( luis )) aragon y (( seijo )
        será incorrecto.
        Para ello utiliza un array que inserte el valor “(“ cada vez que lo encuentres y elimina el último elemento del
        array cada vez que encuentres “)”. Para eliminar tiene que existir por lo menos un valor. Si al final el array
        está vacio el texto es correcto.*/

            var profe = "( luis )) aragon y (( seijo )";
            
            var prueba = new Array();
            var temp = "";
            var cont = 0;
            
            for(var i = 0; i< profe.length; i++){
                temp = profe[i];
                if(temp == "("){
                    prueba.unshift("(");
                    cont ++;
                }
                if(temp == ")"){
                    if (cont>0){
                    prueba.pop();
                        cont --;
                        }
                    else{
                        prueba.unshift(")");
                    }
                }
            }
            
            if(prueba.length == 0){
                document.write("Los Paréntesis están correctos");
            }
            else{
                document.write("Hay un paréntesis de más");
            }
            
        </script>

    </body>
    </html>





### 19. Carga un array con 50 nombres de alumnos, ordénalo alfabéticamente y repártelos al azar en una tabla de 10 filas y 5 columnas.

#### Código:


    <!doctype html>
    <html>
    <head>
    <meta charset="utf-8">
    <title>Ejercicio 19</title>
    <script>
    // JavaScript Document

    //FUNCIÓN QUE CREA UNA TABLA CON LOS NOMBRES ALEATORIOS
    function crearTabla(filas, columnas) {
        var numero = 0;
        var temp = "";
        temp = "<table border>";
        //BUCLE PARA RECORRER EL ARRAY BIDIMENSIONAL
        for (var i = 0; i < filas; i++) {
            temp += "<tr>";
            for (var j = 0; j < columnas; j++) {
                //GENERAMOS UN ALEATORIO ENTRE 0 Y EL TAMAÑO DEL ARRAY DE NOMBRES
                numero = Math.floor(Math.random() * arrainom.length); //random de la longitud del array
                //GUARDAMOS EL VALOR DE ESA POSICIÓN EN EL ARRAY DE NOMBRES
                temp += "<td>" + arrainom[numero] + "</td>";
                //BORRAMOS ESA POSICIÓN PARA QUE NO VUELVA A SALIR. EL TAMAÑO DEL ARRAY DISMINUYE EN 1
                arrainom.splice(numero, 1);
            }
            temp += "</tr>";
        }
        temp += "</table>";
        return temp;
    }
    </script>
    </head>

    <body>
    <script>
            /*19) Necesitamos distribuir un array de 50 alumnos, cuyos nombres están ordenados alfabéticamente, de
    forma aleatoria en 10 filas y 5 columnas. Realiza un script que cargue un array con 50 nombres, los ordene
    de forma alfabética y luego los distribuya de forma aleatoria con respecto al nombre entre las 10 filas y 5
    columnas.*/

    //DECLARACIÓN DEL STRING CON LOS 50 NOMBRES
    var nombres = "Xilenia,Justa,Lucía,Paula,Cristina,Fara,Marta,Sara,Elena,Laura,Santiago,Jose,Manuel,Juan,David,Javier,Carlos,Daniel,Miguel,Pedro,Rania,Camila,Valentina,Isabella,Valeria,Daniela,Mariana,Piluca,Victoria,Gabriela,Ximena,Andrea,Natalia,Mía,Martina,Layla,Samantha,María,Carmela,Nicole,Alejandra,Paulina,Emily,Sandra,Fernanda,Luciana,Sofía,Melanie,Regina,Catalina";

            //CONVERTIMOS EL STRING EN UN ARRAY
            var arrainom = nombres.split(",");
            
            //ORDENAMOS EL ARRAY
            arrainom.sort();
            
            var filas = 10;
            var columnas = 5;
            
        //LLAMADA A LA FUNCIÓN CREARTABLA
        
        var resultado = crearTabla(filas,columnas);
        
        document.write(resultado);
        
        
            
            
            
        
        
            
            
        </script>
    </body>
    </html>





### 20. Crea dos arrays de 10 números aleatorios y ordénalos. Después crea un tercer array de 20 elementos, también ordenado, que se vaya llenando mientras recorres los otros dos (sin ordenarlo al final).

#### Código:


    <!doctype html>
    <html>
    <head>
    <meta charset="utf-8">
    <title>Ejercicio 20</title>
    <script>
    // JavaScript Document

    function aleatorio(min=1,max=100){
        var aleat = Math.round((Math.random() * (max-min))+min);
        return aleat;
    }
    </script>
    </head>

    <body>

    <script>
        /*20) Crea dos arrays de 10 elementos y rellénalo con valores aleatorios. Luego ordena los dos arrays. Realiza
    un script que cree un tercer array de 20 elementos con los elementos de los dos arrays anteriores y ordenados
    (hay que ir creándolo a medida que se lean los arrays, no vale ordenarlo al final de todo)*/
        
        //DECLARAMOS LOS DOS ARRAYS DE 10 ELEMENTOS
        var array1 = new Array(10);
        var array2 = new Array(10);
        var array3 = new Array();
        
        //LOS LLENAMOS CON NÚMEROS ALEATORIOS DEL 1 AL 100
        for(var i=0; i<10; i++){
            array1[i] = aleatorio();
            array2[i] = aleatorio();
        }
        
        //ORDENAMOS LOS DOS ARRAYS
        array1.sort(function(a,b){return a-b});
        array2.sort(function(a,b){return a-b});
        
        //BUCLE PARA UNIR LOS DOS ARRAYS EN EL TERCER ARRAY
        for(i=0;i<array1.length; i++){
            
            //REVISAR ALGORITMO DE ORDENACIÓN
            if(array1[i] > array2[i]){
                array3.push(array2[i]);
                array3.push(array1[i]);
            }
            else{
                array3.push(array1[i]);
                array3.push(array2[i]);
            }
        }
        
        //IMPRIMIMOS EL TERCER ARRAY
        for(i=0;i<array3.length; i++){
            document.write(array3[i]+"<br>");
        }
        

        </script>
    </body>
    </html>

**Nota:** esta solución compara solo los elementos que están en la misma posición, así que el resultado no siempre queda ordenado. La forma correcta es la mezcla de la ordenación *merge sort*: avanzar en cada array por separado y copiar siempre el menor de los dos.

    var i = 0, j = 0;
    while (i < array1.length && j < array2.length) {
      if (array1[i] <= array2[j]) array3.push(array1[i++]);
      else array3.push(array2[j++]);
    }
    while (i < array1.length) array3.push(array1[i++]);
    while (j < array2.length) array3.push(array2[j++]);





### 21. Programa la reserva de butacas de un cine de 13 filas y 20 columnas: muestra la sala con las butacas ocupadas, pide fila y columna, indica si está libre, confirma la reserva y lista las butacas reservadas.

#### Código:


    <!doctype html>
    <html>

    <head>
      <meta charset="utf-8">
      <title>Ejercicio 21</title>
      <script>
    //NUMERO DE FILAS Y COLUMNAS
    var fil = 13;
    var col = 20;
    //CREAMOS EL ARRAY DE 13 ELEMENTOS PARA LAS FILAS
    var arraysala = new Array(13);

    //BUCLE PARA CREAR EL ARRAY BIDIMENSIONAL PARA LAS COLUMNAS EN CADA FILA
    for (var i = 0; i < arraysala.length; i++) {
        arraysala[i] = new Array(20);
    }

    //MÉTODO RESERVAR BUTACA
    function reservar(filabutaca, colbutaca, nombre) {
        var devolver = 0;
        if (arraysala[filabutaca][colbutaca] == undefined) {
            arraysala[filabutaca][colbutaca] = nombre;
            devolver = true;
        } else {
            devolver = false;
        }
        return devolver;
    }

    //MÉTODO IMPRIMIR PATIO DE BUTACAS
    function imprimir() {
        var temp = "";
        temp = "<table class='patio'><tr><th></th><th>0</th><th>1</th><th>2</th><th>3</th><th>4</th><th>5</th><th>6</th><th>7</th><th>8</th><th>9</th><th>10</th><th>11</th><th>12</th><th>13</th><th>14</th><th>15</th><th>16</th><th>17</th><th>18</th><th>19</th></tr>";
        for (var i = 0; i < fil; i++) {
            temp = temp + "<tr><th>" + i + "</th>";
            for (var j = 0; j < col; j++) {
                if (arraysala[i][j] == undefined) {
                    temp = temp + "<td class='libre'><button type='button' class='boton' onclick='reserbut(" + i + "," + j + ")'>" + i + "-" + j + "<br>Libre</td>";
                } else {
                    temp = temp + "<td class='ocupado'>" + i + "-" + j + "<br>" + arraysala[i][j] + "</td>";
                }
            }
            temp = temp + "</tr>";
        }
        temp = temp + "</table>";

        return temp;
    }

    //CAPTURA DEL EVENTO DEL BOTÓN RESERVAR. LLAMA AL MÉTODO RESERVAR Y IMPRIMIR
    function reserbut(fila, columna) {
        var nombre = prompt("Introduce tu nombre");
        var resultado = reservar(fila, columna, nombre);
        if (!resultado) {
            alert("Butaca reservada");
        }
        var impresion = imprimir();
        document.getElementById("patiobutacas").innerHTML = impresion;
    }

    //CAPTURA DEL EVENTO DEL BOTÓN VER PATIO DE BUTACAS. LLAMA A IMPRIMIR
    function llamaImprimir() {
        var impresion = imprimir();
        document.getElementById("patiobutacas").innerHTML = impresion;
    }

    //CAPTURA DEL EVENTO DEL BOTÓN ANULAR RESERVA. ANULA Y LLAMA A IMPRIMIR
    function llamaAnular() {
        var fila = Number(prompt("Introduce la fila"));
        var columna = Number(prompt("Introduce la columna"));
        if(arraysala[fila][columna] != undefined){
            arraysala[fila][columna] = undefined;
            alert("Reserva anulada");
        }
        llamaImprimir();
    }
    </script>
      <style>
    /*-----------ESTILOS DE LOS DIVS-------------*/
    #cuerpo {
        width: 80%;
        background-color: darkturquoise;
        margin: 0 auto;
    }
    #botones {
        width: 100%;
        margin: 0 auto;
        text-align: center;
    }
    #patiobutacas {
        width: 100%;
        margin: 0 auto;
        padding: 5px;
    }
    /*---------------FORMULARIO BOTÓN VER-------------*/
    .form {
        text-align: center;
        margin: 0 auto;
        font-size: 25px;
        padding: 5px;
    }
    .form td {
        border: 1px solid blue;
    }
    .botonver {
        width: 80px;
        padding: 6px 8px;
        background-color: blue;
        color: white;
        font-size: 20px;
    }
    .botonanular{
        width: 80px;
        padding: 6px 8px;
        background-color: red;
        color: white;
        font-size: 20px;
    }
    /*----------TABLA DE BUTACAS----------------*/
    .patio {
        margin: 0 auto;
    }
    .patio td {
        width: 60px;
        height: 60px;
        text-align: center;
    }
    .patio td:hover {
        color: white;
    }
    .patio th {
        background-color: white;
    }
    .ocupado {
        background-color: #CC3C3C;
    }
    .ocupado:hover {
    }
    .libre {
        background-color: #60B40F;
    }
    .libre:hover {
    }
    .boton {
        width: 60px;
        height: 60px;
        background-color: green;
    }
    .boton:hover {
        color: white;
    }
    /*----------------FIN DEL CSS---------------------*/
    </style>
    </head>

    <body>

      <!--21) Haz un script que permita reservar butacas en un cine de 13 filas y 20 columnas. Necesitaremos :
    imprimir la sala indicando las butacas ocupadas. Preguntar al usuario fila y columna deseada. Indicar si está
    libre o no. Si está libre confirmar la petición. Listar solo las butacas reservadas. Realiza las funciones
    necesarias.-->
      
        
          <h1>Compra de Entradas</h1>
          <table class="form">
            <tr>
              <th colspan="2">Ver Patio de Butacas</th>
              <th>
                <button type="button" class="botonver" onclick="llamaImprimir()">Ver</button>
              </th>
            </tr>
          </table>
          
        
        
        
            <table class="form">
            <tr>
              <th colspan="2">Anular reserva</th>
              <th>
          <button type="button" class="botonanular" onclick="llamaAnular()">Anular</button>
          </th>
            </tr>
          </table>
        
      

    </body>

    </html>





### 22. Pide una frase por teclado y crea un array con sus palabras. Muestra el número de palabras, la primera y la última, el array ordenado de la A a la Z y de la Z a la A, y todo en mayúsculas.

#### Código:


    <!doctype html>
    <html>
    <head>
    <meta charset="utf-8">
    <title>Ejercicio 22</title>
    </head>

    <body>
    <script>
        /*22) Pide una arrayPalabras por teclado. Crea un array con cada una de las palabras de la arrayPalabras introducida.
    Indica :
    - Número de palabras
    - La primera y última palabra del array
    - Muestra el array ordenado de la a-z
    - Muestra el array ordenado de la z-a
    - Convierte todo el array a mayúsculas.*/
        
        var textoTeclado = prompt("Introduce un texto");

        var texto = textoTeclado.toLowerCase();
        
        var arrayPalabras = texto.split(" ");
        
        var numpalabras = arrayPalabras.length;
        
        document.write("Número de palabras: "+numpalabras+"<br>");
        
        var primera = arrayPalabras[0];
        
        document.write("Primera palabra: "+primera+"<br>");
        
        var ultima = arrayPalabras[arrayPalabras.length-1];
        
        document.write("Última palabra: "+ultima+"<br>");
        
        var ordenado = arrayPalabras.sort();
        
        document.write("Palabras ordenadas A - Z: "+ordenado+"<br>");
        
        var reves = arrayPalabras.reverse();
        
        document.write("Palabras ordenadas Z - A: "+reves+"<br>");
        
        for(var i=0;i<arrayPalabras.length; i++){
            document.write(arrayPalabras[i].toUpperCase()+" ");
        }
        
        

        </script>

    </body>
    </html>



¿Quieres practicar con corrección automática? Prueba los [retos de JavaScript de easycode](https://easycode.es/retos.html).
