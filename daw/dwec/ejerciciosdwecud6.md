> Versión web con la teoría y el resto de la materia: [https://daw.easycode.es/ejerciciosdwecud6.php](https://daw.easycode.es/ejerciciosdwecud6.php)

# Ejercicios Tema 6: el DOM

Ejercicios resueltos para leer y modificar una página con JavaScript: recorrer nodos y atributos, crear elementos al pulsar un botón y trabajar con tablas, formularios y listas. Pulsa **Ejecutar** para probar cada uno. La teoría está en [JavaScript en el navegador: el DOM](apuntesdwecdom.php) y [eventos](apuntesdweceventos.php).



### 1. Recorre todos los nodos de la página y muestra el nombre y el tipo de cada uno en un elemento con id «resultado», usando `innerHTML`. Debe funcionar en cualquier página y ejecutarse al pulsar un botón.

#### Código:


    <!-- 1) Recorre todos los elementos de una página web indicando sus elementos. Muestra el resultado en un
    campo llamado “resultado” por medio de innerHTML (Ejemplo en punto 3.1). Realiza el script de forma que
    funcione para cualquier página html. El script se ejecutará cuando el usuario pulse click en un botón. -->
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <title>Ejercicio 1 - Tema 6</title>
        <style>
            .cabecera,
            .principal,
            .enunciado,
            .pie {
                padding: 20px;
                margin-top: 20px;
            }

            button {
                margin: 5px;
            }
        </style>
        <script>
            //############## CÓDIGO QUE MUESTRA INFORMACIÓN DE LOS ELEMENTOS DE LA PÁGINA
            //Función que se ejecuta al pulsar en el botón mostrar elementos
            function leer() {
                //Se inicializan las variables y se llama a show_CN
                var salida = "";
                var indice = 0;
                show_CN();
            }
            //Función que crea el string con la información de los nodos
            function show_CN() {
                //Guarda el documento
                var d = document;
                //Guarda el número de nodos del body
                var l = d.body.childNodes.length;
                salida = "";
                indice = 0;
                //Recorre los nodos y guarda un mensaje por cada uno de ellos
                for (i = 0; i < l; i++) {
                    salida = salida + 'Nodo: ' + d.body.childNodes[i].nodeName + ', Tipo: ' +
                        d.body.childNodes[i].nodeType + '<br>';
                    //Llama a la función damehijos que recorrerá los hijos de cada nodo
                    damehijos(d.body.childNodes[i]);
                }
                //alert(salida);
                document.getElementById("resultado").innerHTML = salida;
            }
            //Función que crea el string con la información de los hijos
            function damehijos(nodo) {
                var hijo;
                //Variables para poner los guiones y darle formato al mensaje
                indice = indice + 2;
                //Llama a la función guione para calcular cuántos hay que poner
                salida = salida + guiones(indice);
                //Recorre cada hijo y guarda un mensaje con cada uno de ellos
                for (var x = 0; x < nodo.childNodes.length; x++) {
                    salida = salida + 'Nodo: ' + nodo.childNodes[x].nodeName + ', Tipo: ' +
                        nodo.childNodes[x].nodeType;
                    hijo = nodo.childNodes[x];
                    // if (nodo.childNodes[x].nodeType == 1) { // si es de tipo elemento, vemos sus atributos
                    //     atributos(hijo); // Vemos los atributos de cada nodo si los hay
                    // }
                    salida = salida + "<br>";
                    //Llama a la función de manera recursiva. Mientras haya hijos de hijos
                    damehijos(hijo);
                }
                indice = indice - 2;
            }
            //Función para calcular cuántos guiones se deben poner en cada línea
            function guiones(valor) {
                var resul = "";
                for (var i = 1; i <= valor; i++) {
                    resul += "-";
                }
                return resul;
            }
            //Función que muestra los atributos de cada nodo
            // function atributos(nodo) {
            //     salida = salida + "[";
            //     for (var x = 0; x < nodo.attributes.length; x++) {
            //         salida = salida + ", Atributo: (" + nodo.attributes[x].name +
            //             "=" + nodo.attributes[x].value + ")";
            //     }
            //     salida = salida + "]";
            // }
        </script>
    </head>

    <body>

        
            
                
                    <h2>Ejercicio 1 - UD6</h2>
                
            
            
                
                    <h3>Enunciado</h3>
                    <p class="bg-white">Recorre todos los elementos de una página web indicando sus elementos. Muestra el resultado en un campo llamado
                        “resultado” por medio de innerHTML (Ejemplo en punto 3.1). Realiza el script de forma que funcione para
                        cualquier página html. El script se ejecutará cuando el usuario pulse click en un botón.</p>
                
            
            
                
                    
                        
                            <h3>Botones</h3>
                            <button type="button" class="btn btn-success float-left" onclick="leer()">Mostrar elementos</button>
                            <button type="button" class="btn btn-dark float-left" onclick="location.reload()">Recargar página</button>
                        
                        
                            <img src="data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%27200%27 height=%27200%27%3E%3Crect width=%27200%27 height=%27200%27 fill=%27%233b82f6%27/%3E%3Ctext x=%27100%27 y=%27108%27 font-size=%2724%27 text-anchor=%27middle%27 fill=%27white%27%3EImagen 1%3C/text%3E%3C/svg%3E" width="200" height="200" alt="img1" class="img-fluid">
                            <img src="data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%27200%27 height=%27200%27%3E%3Crect width=%27200%27 height=%27200%27 fill=%27%2310b981%27/%3E%3Ctext x=%27100%27 y=%27108%27 font-size=%2724%27 text-anchor=%27middle%27 fill=%27white%27%3EImagen 2%3C/text%3E%3C/svg%3E" width="200" height="200" alt="img2" class="img-fluid">
                        
                    
                
                
                    <h3>Elementos de la página</h3>
                    
                    
                
            
            
                
                    <ul class="list-group">
                        <li class="list-group-item">Primer item</li>
                        <li class="list-group-item">Segundo item</li>
                        <li class="list-group-item">Tercer item</li>
                        <li class="list-group-item">Cuarto item</li>
                    </ul>
                
            
            
                
                    <table class="table table-dark table-striped">
                        <thead>
                            <tr>
                                <th>Título 1</th>
                                <th>Título 2</th>
                                <th>Título 3</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Celda 1</td>
                                <td>Celda 2</td>
                                <td>Celda 3</td>
                            </tr>
                            <tr>
                                <td>Celda 4</td>
                                <td>Celda 5</td>
                                <td>Celda 6</td>
                            </tr>
                            <tr>
                                <td>Celda 7</td>
                                <td>Celda 8</td>
                                <td>Celda 9</td>
                            </tr>
                        </tbody>
                    </table>
                
            
            
                
                    <h3>Texto lorem ipsum</h3>
                    <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Sequi earum numquam expedita cumque minima laborum
                        odit ducimus consequatur</p>
                    <p>quasi voluptatem, nihil eos ad nisi cum, totam neque. Nobis, rerum sed!</p>
                
            
            
                
                    <h2>Pie de página</h2>
                
            
        


    </body>

    </html>





### 2. Recorre todos los atributos de cada elemento de la página y muéstralos en el mismo elemento del ejercicio anterior, al pulsar un botón.

#### Código:


    <!-- 2) Recorre todos los atributos de cada elemento de la misma página web y muestralos en el mismo campo del
    punto anterior. El script se ejecutará cuando el usuario pulse click en un botón. -->
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <title>Ejercicio 2 - Tema 6</title>
        <style>
            .cabecera,
            .principal,
            .enunciado,
            .pie {
                padding: 20px;
                margin-top: 20px;
            }
            button{
                margin: 5px;
            }
        </style>
        <script>
            //############## CÓDIGO QUE MUESTRA INFORMACIÓN DE LOS ATRIBUTOS DE LA PÁGINA ######################
            function leer() {
                var salida = "";
                var indice = 0;
                show_CN();
            }

            function show_CN() {
                var d = document;
                var l = d.body.childNodes.length;
                salida = "";
                indice = 0;
                for (i = 0; i < l; i++) {
                    // salida = salida + 'Nodo: ' + d.body.childNodes[i].nodeName + ', Tipo de Nodo: ' +
                    //     d.body.childNodes[i].nodeType + ', Contenido: ' + d.body.childNodes[i].nodeValue;
                    damehijos(d.body.childNodes[i]);
                }
                //alert(salida);
                document.getElementById("resultado").innerHTML = salida;
            }

            function damehijos(nodo) {
                var hijo;
                indice = indice + 2;
                //salida = salida + guiones(indice);
                for (var x = 0; x < nodo.childNodes.length; x++) {
                    // salida = salida + 'Nodo: ' + nodo.childNodes[x].nodeName + ', Tipo de Nodo: ' +
                    //     nodo.childNodes[x].nodeType + ', Contenido: ' +
                    //     nodo.childNodes[x].nodeValue;
                    hijo = nodo.childNodes[x];
                    if (nodo.childNodes[x].nodeType == 1) { // si es de tipo elemento, vemos sus atributos
                        atributos(hijo); // Vemos los atributos de cada nodo si los hay
                    }
                    //salida = salida + "<br>";
                    damehijos(hijo);
                }
                indice = indice - 2;
            }

            function guiones(valor) {
                var resul = "";
                for (var i = 1; i <= valor; i++) {
                    resul += "-";
                }
                return resul;
            }

            function atributos(nodo) {
                //salida = salida + "Atributos: [";
                for (var x = 0; x < nodo.attributes.length; x++) {
                    //if (nodo.attributes[x].specified) { //Si el nodo tiene atributos devuelve true
                    salida = salida + "Atributo (" + nodo.attributes[x].name +
                        "=" + nodo.attributes[x].value + ")<br>";
                    //}
                }
                //salida = salida + "]<br>";
            }
        </script>
    </head>

    <body>

        
            
                
                    <h2>Ejercicio 2 - UD6</h2>
                
            
            
                
                    <h3>Enunciado</h3>
                    <p class="bg-white">Recorre todos los atributos de cada elemento de la misma página web y muestralos en el mismo campo del punto
                        anterior. El script se ejecutará cuando el usuario pulse click en un botón.</p>
                
            
            
                
                    
                        
                                <h3>Botones</h3>
                            <button type="button" class="btn btn-success float-left" onclick="leer()">Mostrar atributos</button>
                            <button type="button" class="btn btn-dark float-left" onclick="location.reload()">Recargar página</button>
                        
                        
                            <img src="data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%27200%27 height=%27200%27%3E%3Crect width=%27200%27 height=%27200%27 fill=%27%233b82f6%27/%3E%3Ctext x=%27100%27 y=%27108%27 font-size=%2724%27 text-anchor=%27middle%27 fill=%27white%27%3EImagen 1%3C/text%3E%3C/svg%3E" width="200" height="200" alt="img1" class="img-fluid">
                            <img src="data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%27200%27 height=%27200%27%3E%3Crect width=%27200%27 height=%27200%27 fill=%27%2310b981%27/%3E%3Ctext x=%27100%27 y=%27108%27 font-size=%2724%27 text-anchor=%27middle%27 fill=%27white%27%3EImagen 2%3C/text%3E%3C/svg%3E" width="200" height="200" alt="img2" class="img-fluid">
                        
                    
                
                
                    <h3>Atributos de la página</h3>
                    
                    
                
            
            
                
                    <ul class="list-group">
                        <li class="list-group-item">Primer item</li>
                        <li class="list-group-item">Segundo item</li>
                        <li class="list-group-item">Tercer item</li>
                        <li class="list-group-item">Cuarto item</li>
                    </ul>
                
            
            
                
                    <table class="table table-dark table-striped">
                        <thead>
                            <tr>
                                <th>Título 1</th>
                                <th>Título 2</th>
                                <th>Título 3</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Celda 1</td>
                                <td>Celda 2</td>
                                <td>Celda 3</td>
                            </tr>
                            <tr>
                                <td>Celda 4</td>
                                <td>Celda 5</td>
                                <td>Celda 6</td>
                            </tr>
                            <tr>
                                <td>Celda 7</td>
                                <td>Celda 8</td>
                                <td>Celda 9</td>
                            </tr>
                        </tbody>
                    </table>
                
            
            
                
                    <h3>Texto lorem ipsum</h3>
                    <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Sequi earum numquam expedita cumque minima laborum
                        odit ducimus consequatur</p>
                    <p>quasi voluptatem, nihil eos ad nisi cum, totam neque. Nobis, rerum sed!</p>
                
            
            
                
                    <h2>Pie de página</h2>
                
            
        


    </body>

    </html>





### 3. Recorre todos los enlaces de la página con `document.links` y muéstralos en un elemento de la misma, al pulsar un botón.

#### Código:


    <!-- 3) Recorre todos los enlaces de una página web y muestralos en un campo de la misma. El script se ejecutará
    cuando el usuario pulse click en un botón. -->
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <title>Ejercicio 3 - Tema 6</title>
        <style>
            .cabecera,
            .principal,
            .enunciado,
            .pie {
                padding: 20px;
                margin-top: 20px;
            }
            button{
                margin: 5px;
            }
        </style>
        <script>
            //############## CÓDIGO QUE MUESTRA INFORMACIÓN DE LOS ATRIBUTOS DE LA PÁGINA ######################
            //Función que se ejecuta al pulsar el botón Mostrar enlaces
            function leer() {
                //Inicializa las variables
                var texto = "";
                //Guarda todos los enlaces del documento
                var enlaces = document.links;
                //Los recorre y guarda un mensaje con cada uno de ellos
                for (var i = 0; i < enlaces.length; i++) {
                    texto = texto + enlaces[i].innerHTML + "<br>";
                }
                //Se muestra el mensaje en el div id resultado
                document.getElementById("resultado").innerHTML = texto;
            }
        </script>
    </head>

    <body>

        
            
                
                    <h2>Ejercicio 3 - UD6</h2>
                
            
            
                
                    <h3>Enunciado</h3>
                    <p class="bg-white">Recorre todos los enlaces de una página web y muestralos en un campo de la misma. El script se ejecutará
                        cuando el usuario pulse click en un botón.</p>
                
            
            
                
                    
                        
                                <h3>Botones</h3>
                            <button type="button" class="btn btn-success float-left" onclick="leer()">Mostrar enlaces</button>
                            <button type="button" class="btn btn-dark float-left" onclick="location.reload()">Recargar página</button>
                        
                        
                            <img src="data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%27200%27 height=%27200%27%3E%3Crect width=%27200%27 height=%27200%27 fill=%27%233b82f6%27/%3E%3Ctext x=%27100%27 y=%27108%27 font-size=%2724%27 text-anchor=%27middle%27 fill=%27white%27%3EImagen 1%3C/text%3E%3C/svg%3E" width="200" height="200" alt="img1" class="img-fluid">
                            <img src="data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%27200%27 height=%27200%27%3E%3Crect width=%27200%27 height=%27200%27 fill=%27%2310b981%27/%3E%3Ctext x=%27100%27 y=%27108%27 font-size=%2724%27 text-anchor=%27middle%27 fill=%27white%27%3EImagen 2%3C/text%3E%3C/svg%3E" width="200" height="200" alt="img2" class="img-fluid">
                        
                    
                
                
                    <h3>Enlaces de la página</h3>
                    
                    
                
            

            
                
                    <ul class="list-group">
                        <li class="list-group-item">
                            <a href="https://www.google.es">Google</a>
                        </li>
                        <li class="list-group-item">
                            <a href="https://www.youtube.es">Youtube</a>
                        </li>
                        <li class="list-group-item">
                            <a href="https://www.linkedin.es">Linkedin</a>
                        </li>
                        <li class="list-group-item">
                            <a href="https://www.firefox.es">Firefox</a>
                        </li>
                    </ul>
                
            
            
                
                    <table class="table table-dark table-striped">
                        <thead>
                            <tr>
                                <th>
                                    <a href="https://www.google.es">Google</a>
                                </th>
                                <th>
                                    <a href="https://www.youtube.es">Youtube</a>
                                </th>
                                <th>
                                    <a href="https://www.linkedin.es">Google</a>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Celda 1</td>
                                <td>Celda 2</td>
                                <td>Celda 3</td>
                            </tr>
                            <tr>
                                <td>Celda 4</td>
                                <td>Celda 5</td>
                                <td>Celda 6</td>
                            </tr>
                            <tr>
                                <td>Celda 7</td>
                                <td>Celda 8</td>
                                <td>Celda 9</td>
                            </tr>
                        </tbody>
                    </table>
                
            
            
                    
                        <h3>Texto lorem ipsum</h3>
                        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Sequi earum numquam <a href="https://www.lorem.com">Página de Lorem Ipsum</a> expedita cumque minima laborum
                            odit ducimus consequatur</p>
                        <p>quasi voluptatem, nihil eos ad nisi cum, totam neque. Nobis, rerum sed!</p>
                    
                
                
                    
                        <h2>Pie de página <a class="bg-white float-right" href="#">Copyright</a></h2>
                    
                
        


    </body>

    </html>





### 4. En una tabla de al menos 10 filas, colorea las filas pares de un color distinto a las impares al pulsar un botón. Hazlo de dos formas: cambiando el `background-color` de cada fila y cambiando su atributo `class`. Debe funcionar con cualquier tabla conociendo solo su id.

#### Código:


    <!-- 4) En una tabla de como mínimo 10 filas, cuando el usuario haga click en un botón, muestra las filas pares
    de un color distinto a las impares. Plantealo de 2 formas distintas :
    4.1) Cambiando el background-color de cada fila.
    4.2) Modificando el atributo class de cada fila según convenga.
    Realiza el script de forma que funcione para cualquier tabla conociendo solamente el “id” de la tabla -->
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <title>Ejercicio 4 - Tema 6</title>
        <style>
            .cabecera,
            .principal,
            .enunciado,
            .pie {
                padding: 20px;
                margin-top: 20px;
            }
            button{
                margin: 5px;
            }

            #mensaje {
                padding: 25px;
            }

            .azul {
                background-color: blue;
            }

            .rojo {
                background-color: red;
            }
        </style>
        <script>
            //Función que genera la tabla en el div id talbajs
            function generaTabla() {
                // Obtener la referencia del elemento body
                var body = document.getElementsByTagName("body")[0];
                // Crea un elemento <table> y un elemento <tbody>
                var tabla = document.createElement("table");
                var tblBody = document.createElement("tbody");

                // Crea las celdas
                for (var i = 0; i < 15; i++) {
                    // Crea las hileras de la tabla
                    var fila = document.createElement("tr");
                    for (var j = 0; j < 8; j++) {
                        // Crea un elemento <td> y un nodo de texto, hace que el nodo de
                        // texto sea el contenido de <td>, ubica el elemento <td> al final
                        // de la hilera de la tabla
                        var celda = document.createElement("td");
                        var textoCelda = document.createTextNode(i + " - " + j);
                        celda.appendChild(textoCelda);
                        fila.appendChild(celda);
                    }
                    // agrega la hilera al final de la tabla (al final del elemento tblbody)
                    tblBody.appendChild(fila);
                }
                // posiciona el <tbody> debajo del elemento <table>
                tabla.appendChild(tblBody);
                //Guarda el div donde se va a crear la tabla
                var divTabla = document.getElementById("tablajs");
                // Pone la tabla como hija del div id tablajs
                divTabla.appendChild(tabla);
                // modifica el atributo "border" de la tabla y lo fija a "2";
                tabla.setAttribute("border", 2);
                tabla.setAttribute("id", "tabla");
                //Modifica propiedades css de la tabla
                tblBody.style.backgroundColor = "white";
                tblBody.style.color = "green";
                tblBody.style.fontWeight = "bold";
            }

            function pares() {
                var tabla = document.getElementById("tabla");
                var filas = tabla.getElementsByTagName("tr");
                for (var i = 0; i < filas.length; i++) {
                    if (i % 2 == 0) {
                        filas[i].style.backgroundColor = "blue";
                    }
                }
            }

            function impares() {
                var tabla = document.getElementById("tabla");
                var filas = tabla.getElementsByTagName("tr");
                for (var i = 0; i < filas.length; i++) {
                    if (i % 2 != 0) {
                        filas[i].style.backgroundColor = "red";
                    }
                }
            }

            function pares2() {
                var tabla = document.getElementById("tabla");
                var filas = tabla.getElementsByTagName("tr");
                for (var i = 0; i < filas.length; i++) {
                    if (i % 2 == 0) {
                        filas[i].className = "azul";
                    }
                }
            }

            function impares2() {
                var tabla = document.getElementById("tabla");
                var filas = tabla.getElementsByTagName("tr");
                for (var i = 0; i < filas.length; i++) {
                    if (i % 2 != 0) {
                        filas[i].className = "rojo";
                    }
                }
            }

            function recargar() {

            }
        </script>
    </head>

    <body>

        
            
                
                    <h2>Ejercicio 4 - UD6</h2>
                
            
            
                
                    <h3>Enunciado</h3>
                    <p class="bg-white">En una tabla de como mínimo 10 filas, cuando el usuario haga click en un botón, muestra las filas pares de
                        un color distinto a las impares. Plantealo de 2 formas distintas :</p>
                    <ul>
                        <li class="bg-white">4.1) Cambiando el background-color de cada fila.</li>
                        <li class="bg-white">4.2) Modificando el atributo class de cada fila según convenga.</li>
                    </ul>
                    <p class="bg-white">Realiza el script de forma que funcione para cualquier tabla conociendo solamente el “id” de la tabla</p>
                
            

            
                
                    <h3>Botones</h3>
                    <button type="button" class="btn btn-danger float-left" onclick="generaTabla()">Generar tabla</button>
                    <button type="button" class="btn btn-success float-left" onclick="pares()">Pintar pares 1</button>
                    <button type="button" class="btn btn-success float-left" onclick="impares()">Pintar impares 1</button>
                    <button type="button" class="btn btn-success float-left" onclick="pares2()">Pintar pares 2</button>
                    <button type="button" class="btn btn-success float-left" onclick="impares2()">Pintar impares 2</button>
                    <button type="button" class="btn btn-dark float-right" onclick="location.reload()">Recargar página</button>
                
            
            
                
                    
                        <h3>Tabla autogenerada. Pulsa el botón "Generar tabla"</h3>
                        <script>
                        </script>
                    
                
            
            
                
                    <h2>Pie de página</h2>
                
            
          
        

    </body>

    </html>





### 5. Crea un `div` con varios párrafos al pulsar un botón, usando `createElement` y `appendChild`.

#### Código:


    <!-- 5) Crea un “div” con un contenido de varios párrafos cuando el usuario haga click en un botón. -->
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <title>Ejercicio 5 - Tema 6</title>
        <style>
            .cabecera,
            .principal,
            .enunciado,
            .pie {
                padding: 20px;
                margin-top: 20px;
            }

            #parrafos {
                padding: 20px;
            }

            #botones {
                padding: 20px;
                text-align: center;
            }
            button{
                margin: 5px;
            }
        </style>
        <script>
            function generaDiv() {
                // Obtener la referencia del elemento body
                var body = document.getElementsByTagName("body")[0];
                // Crea un elemento Div
                var elemDiv = document.createElement("div");
                //Creamos un elemento párrafo 1
                var elemParrafo1 = document.createElement("p");
                //Creamos el contenido del párrafo 1
                var contenido1 = document.createTextNode("Este es el primer párrafo");
                //Añadimos el nodo Text como hijo del elemento párrafo 1
                elemParrafo1.appendChild(contenido1);
                //Creamos el elemento párrafo 2
                var elemParrafo2 = document.createElement("p");
                //Creamos el contenido del párrafo 2
                var contenido2 = document.createTextNode("Este es el segundo párrafo");
                //Añadimos el nodo Text como hijo del elemento párrafo 2
                elemParrafo2.appendChild(contenido2);
                //Creamos el elemento párrafo 3
                var elemParrafo3 = document.createElement("p");
                //Creamos el contenido del párrafo 2
                var contenido3 = document.createTextNode("Este es el tercer párrafo");
                //Añadimos el nodo Text como hijo del elemento párrafo 3
                elemParrafo3.appendChild(contenido3);
                //Añadimos el nodo párrafo 1 como hijo del elemento Div
                elemDiv.appendChild(elemParrafo1);
                //Añadimos el nodo párrafo 2 como hijo del elemento Div
                elemDiv.appendChild(elemParrafo2);
                //Añadimos el nodo párrafo 3 como hijo del elemento Div
                elemDiv.appendChild(elemParrafo3);
                //Añadimos el elemento Div como hijo del documento
                var divMostrar = document.getElementById("parrafos");
                divMostrar.appendChild(elemDiv);
                //Le ponemos una clase fondo blanco a los parrafos dle divMostrar
                var parraf = divMostrar.getElementsByTagName("p");
                for (var i = 0; i < parraf.length; i++) {
                    parraf[i].setAttribute("class", "bg-white");
                }
            }
        </script>
    </head>

    <body>

        
            
                
                    <h2>Ejercicio 5 - UD6</h2>
                
            
            
                
                    <h3>Enunciado</h3>
                    <p class="bg-white">Crea un “div” con un contenido de varios párrafos cuando el usuario haga click en un botón.</p>
                
            

            
                
                    <h3>Botones</h3>
                    <button type="button" class="btn btn-danger float-left" onclick="generaDiv()">Crear un Div con varios párrafos</button>
                    <button type="button" class="btn btn-dark float-right" onclick="location.reload()">Recargar página</button>
                
            

            
                
                    <h3>Párrafos</h3>
                
            
            
                
                    <h2>Pie de página</h2>
                
            
        
    </body>

    </html>





### 6. Crea un formulario con un campo de teléfono y un botón «+». Cada vez que se pulse, añade otro campo de teléfono antes del botón, tantos como quiera el usuario.

#### Código:


    <!-- 6) Crea un formulario con, entre otros, un campo teléfono y un botón de añadir (+) al final del mismo.
    Cuando el usuario haga click en ese botón, crea otro campo teléfono a continuación del anterior y antes del
    botón (+). El usuario podrá añadir tantos teléfonos como desee. -->
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <title>Ejercicio 6 - Tema 6</title>
        <style>
            .cabecera,
            .principal,
            .enunciado,
            .pie {
                padding: 20px;
                margin-top: 20px;
            }

            .separa {
                margin: 5px;
            }
        </style>
        <script>
            //Función validar que se ejecutará al pulsar Enviar
            function validar() {
                alert("validando");
                //Aquí iría el código de validación
                return false;
            }
            //Inicializa el contador para el número del campo
            var cont = 2;

            //Función que se ejecuta al pulsar Añadir
            function masTel() {
                //Crea un elemento input
                var campo = document.createElement("input");
                //Guarda la celda donde está el input telefono
                var celdaTel = document.getElementById("telefonos");
                //Pone el nuevo input en esa celda
                celdaTel.appendChild(campo);
                //Añade atributos al input creado
                campo.setAttribute("type", "number");
                campo.setAttribute("name", "telefono" + cont);
                campo.setAttribute("placeholder", "telefono " + cont);
                campo.setAttribute("class", "separa");
                cont++
            }
        </script>
    </head>

    <body>

        

            
                
                    <h2>Ejercicio 6 - UD6</h2>
                
            

            
                
                    <h3>Enunciado</h3>
                    <p class="bg-white">Crea un formulario con, entre otros, un campo teléfono y un botón de añadir (+) al final del mismo. Cuando
                        el usuario haga click en ese botón, crea otro campo teléfono a continuación del anterior y antes del
                        botón (+). El usuario podrá añadir tantos teléfonos como desee.</p>
                
            

            
                
                    <h3>Formulario</h3>
                    <form id="formu" action="enviado.html" method="get" onsubmit="return validar()">
                        <table class="table table-responsive">
                            <tr>
                                <td class="titulo">Nombre</td>
                                <td colspan="2">
                                    <input id="nom" type="text" name="nombre" placeholder="Nombre">
                                </td>
                            </tr>
                            <tr>
                                <td class="titulo">Edad</td>
                                <td colspan="2">
                                    <input id="anos" type="text" name="edad" placeholder="Edad">
                                </td>
                            </tr>
                            <tr>
                                <td class="titulo">Teléfono</td>
                                <td id="telefonos" colspan="2">
                                    <input id="telf" type="number" name="telefono1" placeholder="telefono 1">
                                </td>
                                <td>
                                    <button type="button" onclick="masTel()" class="btn-danger">Añadir</button>
                                </td>
                            </tr>
                            <tr>
                                <td class="titulo">Sexo</td>
                                <td>
                                    <select id="sex" name="sexo">
                                        <option value="1">Hombre</option>
                                        <option value="2">Mujer</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="3">
                                    <input class="float-right" type="submit" name="enviar" value="Enviar">
                                </td>
                            </tr>
                        </table>
                    </form>
                    <button type="button" class="btn btn-dark float-right" onclick="location.reload()">Recargar página</button>
                
            

            
                
                    <h2>Pie de página</h2>
                
            
            
        

    </body>

    </html>





### 7. Crea dinámicamente una tabla de 10 filas al pulsar un botón.

#### Código:


    <!-- 7) Crea una tabla de forma dinámica de 10x5 filas cuando el usuario haga click en un botón.-->
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <title>Ejercicio 7 - Tema 6</title>
        <style>
            .cabecera,
            .principal,
            .enunciado,
            .pie {
                padding: 20px;
                margin-top: 20px;
            }

            button {
                margin: 5px;
            }
        </style>
        <script>
            function generaTabla() {
                // Obtener la referencia del elemento body
                var body = document.getElementsByTagName("body")[0];
                // Crea un elemento <table> y un elemento <tbody>
                var tabla = document.createElement("table");
                var tblBody = document.createElement("tbody");
                // Crea las celdas
                for (var i = 0; i < 10; i++) {
                    // Crea las hileras de la tabla
                    var fila = document.createElement("tr");
                    for (var j = 0; j < 15; j++) {
                        // Crea un elemento <td> y un nodo de texto, hace que el nodo de
                        // texto sea el contenido de <td>, ubica el elemento <td> al final
                        // de la hilera de la tabla
                        var celda = document.createElement("td");
                        var textoCelda = document.createTextNode(i + " - " + j);
                        celda.appendChild(textoCelda);
                        fila.appendChild(celda);
                    }
                    // agrega la hilera al final de la tabla (al final del elemento tblbody)
                    tblBody.appendChild(fila);
                }
                // posiciona el <tbody> debajo del elemento <table>
                tabla.appendChild(tblBody);
                // appends <table> into <body>
                body.appendChild(tabla);
                // modifica el atributo "border" de la tabla y lo fija a "2";
                tabla.setAttribute("border", 2);
                tabla.setAttribute("id", "tabla");
                var result = document.getElementById("resultado");
                result.appendChild(tabla);
            }
        </script>
    </head>

    <body>

        

            
                
                    <h2>Ejercicio 7 - UD6</h2>
                
            

            
                
                    <h3>Enunciado</h3>
                    <p class="bg-white">Crea una tabla de forma dinámica de 10x5 filas cuando el usuario haga click en un botón.</p>
                
            

            
                
                    <h3>Botones</h3>
                    <button type="button" class="btn btn-danger float-left" onclick="generaTabla()">Generar tabla</button>
                    <button type="button" class="btn btn-dark float-right" onclick="location.reload()">Recargar página</button>
                
            

            
                
                    
                        <h3>Tabla autogenerada. Haz click en "Generar tabla"</h3>
                    
                
            

            
                
                    <h2>Pie de página</h2>
                
            
            
        

    </body>

    </html>

**Nota:** el enunciado pedía 10 × 5 celdas; esta solución crea 10 filas de 15 columnas. Basta con cambiar el 15 del segundo bucle por un 5.





### 8. Añade al ejercicio anterior un botón que coloree las filas impares de la tabla creada.

#### Código:


    <!-- 7) Crea una tabla de forma dinámica de 10x5 filas cuando el usuario haga click en un botón.-->
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <title>Ejercicio 8 - Tema 6</title>
        <style>
            .cabecera,
            .principal,
            .enunciado,
            .pie {
                padding: 20px;
                margin-top: 20px;
            }
            
            .separa {
                margin: 5px;
            }
        </style>
        <script>
            //Función para generar la tabla dinámicamente
            function generaTabla() {
                // Obtener la referencia del elemento body
                var body = document.getElementsByTagName("body")[0];
                // Crea un elemento <table> y un elemento <tbody>
                var tabla = document.createElement("table");
                var tblBody = document.createElement("tbody");
                // Crea las celdas
                for (var i = 0; i < 10; i++) {
                    // Crea las hileras de la tabla
                    var fila = document.createElement("tr");
                    for (var j = 0; j < 15; j++) {
                        // Crea un elemento <td> y un nodo de texto, hace que el nodo de
                        // texto sea el contenido de <td>, ubica el elemento <td> al final
                        // de la hilera de la tabla
                        var celda = document.createElement("td");
                        var textoCelda = document.createTextNode(i + " - " + j);
                        celda.appendChild(textoCelda);
                        fila.appendChild(celda);
                    }
                    // agrega la hilera al final de la tabla (al final del elemento tblbody)
                    tblBody.appendChild(fila);
                }
                // posiciona el <tbody> debajo del elemento <table>
                tabla.appendChild(tblBody);
                // appends <table> into <body>
                body.appendChild(tabla);
                // modifica el atributo "border" de la tabla y lo fija a "2";
                tabla.setAttribute("border", 2);
                tabla.setAttribute("id", "tabla");
                var result = document.getElementById("resultado");
                result.appendChild(tabla);
            }
            //Función para pintar las filas impares cuando se pulse Pintar impares
            function impares() {
                var tabla = document.getElementById("tabla");
                var filas = tabla.getElementsByTagName("tr");
                for (var i = 0; i < filas.length; i++) {
                    if (i % 2 != 0) {
                        filas[i].style.backgroundColor = "red";
                    }
                }
            }
        </script>
    </head>

    <body>

        
            
                
                    <h2>Ejercicio 8 - UD6</h2>
                
            

            
                
                    <h3>Enunciado</h3>
                    <p class="bg-white">Añade un botón al ejercicio anterior para que, al pulsarlo, las filas impares de la tabla creada dinamicamente se coloreen.</p>
                
            

            
                
                    <h3>Botones</h3>
                    <button type="button" class="btn btn-danger float-left" onclick="generaTabla()">Generar tabla</button>
                    <button type="button" class="btn btn-info float-left" onclick="impares()">Pintar impares </button>
                    <button type="button" class="btn btn-dark float-right" onclick="location.reload()">Recargar página</button>
                
            

            
                
                    <h3>Tabla generada con JavaScript</h3>
                
            

            
                
                    <h2>Pie de página</h2>
                
            
        

    </body>

    </html>





### 9. Tenemos dos listas (`select` múltiples) y cuatro botones: «\>» pasa los elementos seleccionados de la izquierda a la derecha, «\>\>» los pasa todos, y «\<» y «\<\<» hacen lo mismo en sentido contrario.

#### Código:


<span class="small">Selecciona primero un elemento de la lista antes de pulsar «\>» o «\<».</span>

    <!-- 7) Crea una tabla de forma dinámica de 10x5 filas cuando el usuario haga click en un botón.-->
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <title>Ejercicio 10 - Tema 6</title>
        <style>
            .cabecera,
            .principal,
            .enunciado,
            .pie {
                padding: 20px;
                margin-top: 20px;
            }
            
            .separa {
                margin: 5px;
            }
            
            #tabla1 {
                margin: 0 auto;
            }
        </style>
        <script>
            //Función para enviar a la derecha el item seleccionado
            function derechaUno() {
                //Declaramos una variable para guardar el item seleccionado
                var pasable;
                //Guardamos el select de la columna 1
                var select1 = document.getElementById("col1");
                //Guardamos los options
                var options = select1.getElementsByTagName("option");
                //Recorremos los options
                for (var i = 0; i < options.length; i++) {
                    //Guardamos el que esté seleccionado
                    if (options[i].selected) {
                        pasable = options[i];
                    }
                }
                //Guardamos el select de la columna 2
                var select2 = document.getElementById("col2");
                //Añadimos el item a la columna 2
                select2.appendChild(pasable);
                //Lo eliminamos de la columna 1 (Se elimina sólo pero es mejor forzarlo)
                //select1.removeChild(pasable);
            }

            function derechaTodo() {
                //Guardamos el select de la columna 1
                var select1 = document.getElementById("col1");
                //Guardamos el select de la columna 2
                var select2 = document.getElementById("col2");
                //Guardamos los options de la columna 1
                var options = select1.getElementsByTagName("option");
                //Calculamos la longitud del array de options
                var long = options.length;
                //Declaramos un nuevo array
                var array = new Array();
                //Recorremos el array de options
                for (var i = 0; i < long; i++) {
                    //Guardamos cada uno en el nuevo array
                    array[i] = options[i];
                }
                //Recorremos el nuevo array
                for (var i = 0; i < long; i++) {
                    //Guardamos cada posición en el select de la columna 2
                    select2.appendChild(array[i]);
                }
            }
            //Las dos funciones siguientes hacen lo mismo que las dos anteriores a la inversa.

            function izquierdaUno() {
                var pasable;
                var select2 = document.getElementById("col2");
                var options = select2.getElementsByTagName("option");
                for (var i = 0; i < options.length; i++) {
                    if (options[i].selected) {
                        pasable = options[i];
                    }
                }
                var select1 = document.getElementById("col1");
                select1.appendChild(pasable);
                select2.removeChild(pasable);
            }

            function izquierdaTodo() {
                var select1 = document.getElementById("col1");
                var select2 = document.getElementById("col2");
                var options = select2.getElementsByTagName("option");
                var long = options.length;
                var array = new Array();
                for (var i = 0; i < long; i++) {
                    array[i] = options[i];
                }
                for (var i = 0; i < long; i++) {
                    select1.appendChild(array[i]);
                }
            }
        </script>
    </head>

    <body>

        
            
                
                    <h2>Ejercicio 10 - UD6</h2>
                
            

            
                
                    <h3>Enunciado</h3>
                    <p class="bg-white">Tenemos dos listbox con unos botones como el siguiente :</p>
                    
                        
                            
                        
                        
                            <p class="bg-white">Cuando el usuario pulse la tecla “>” deberá enviarse del listbox A al listbox B el elemento seleccionado y deberá eliminarse del elemento A. Con la tecla “>>” deberán enviarse todos los elementos que queden de A a B. Las mismas
                                operaciones pero a la inversa se utilizarán para los botones “&lt;” y “&lt;&lt;”, es decir, enviar elementos de la caja B a la caja A, de uno en uno o todos.</p>
                        
                    

                
            

            
                

                    <form id="formu">
                        <h3>Listbox</h3>
                        <table id="tabla1" class="table table-responsive">
                            <td>
                                <select id="col1" multiple="multiple" size="8">
                                    <option value="1">Volvo1</option>
                                    <option value="2">Saab2</option>
                                    <option value="3">Opel3</option>
                                    <option value="4">Audi4</option>
                                    <option value="5">Volvo5</option>
                                    <option value="6">Saab5</option>
                                    <option value="7">Opel7</option>
                                    <option value="8">Audi8</option>
                                </select>

                            </td>
                            <td>
                                <button class="btn-info" type="button" id="mayor" onclick="derechaUno()">&gt;</button>
                            </td>
                            </td>
                            <td>
                                <button class="btn-info" type="button" id="mayormayor" onclick="derechaTodo()">&gt;&gt;</button>
                            </td>
                            </td>
                            <td>
                                <button class="btn-info" type="button" id="menor" onclick="izquierdaUno()">&lt;</button>
                            </td>
                            </td>
                            <td>
                                <button class="btn-info" type="button" id="menormenor" onclick="izquierdaTodo()">&lt;&lt;</button>
                            </td>
                            <td>

                                <select id="col2" multiple="multiple" size="8">

                                </select>

                            </td>
                        </table>
                    </form>
                    <button type="button" class="btn btn-dark float-right" onclick="location.reload()">Recargar página</button>
                
            
            
                
                    <h2>Pie de página</h2>
                
            
        

    </body>

    </html>





### 10. Crea dos campos de texto para que el usuario escriba un valor interno (`value`) y un texto. Al pulsar «Crear», añade un checkbox con ese valor y ese texto.

#### Código:


    <!-- 7) Crea una tabla de forma dinámica de 10x5 filas cuando el usuario haga click en un botón.-->
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <title>Ejercicio 11 - Tema 6</title>
        <style>
            .cabecera,
            .principal,
            .enunciado,
            .pie {
                padding: 20px;
                margin-top: 20px;
            }

            .separa {
                margin: 5px;
            }
        </style>
        <script>
            window.onload = pulsaBoton;

            function pulsaBoton() {
                document.getElementById("crearTodo").onclick = crear;
            }


            function crear() {
                //Guarda el formulario en una variable
                var formulario = document.getElementById("formu");
                //Guarda el array de inputs en inputs
                var inputs = formulario.getElementsByTagName("input");
                //Guarda el valor de los dos inputs
                var texto = inputs[0].value;
                var valor = inputs[1].value;
                //Crea un elemento input
                var radio1 = document.createElement("input");
                //Le pone un atributo type="checkbox"
                radio1.setAttribute("type", "checkbox");
                //Le pone otro atributo type="valor del inputs[1]"
                radio1.setAttribute("value", valor);
                //Guarda la tabla en una variable
                var tabla = document.getElementById("tablaformu");
                //Crea un elemento tr
                var fila = document.createElement("tr");
                //Crea un elemento td
                var celda = document.createElement("td");
                //Crea otro td celda2
                var celda2 = document.createElement("td");
                //Pone el td celda como hijo del tr fila
                fila.appendChild(celda);
                //Pone el td celda2 como hijo del tr fila
                fila.appendChild(celda2);
                //Pone el input radio1 como hijo del td celda
                celda.appendChild(radio1);
                //Crea un nodo de texto textotd con el texto de inputs[0]
                var textotd = document.createTextNode(texto);
                //Pone el nodo de texto textotd como hijo del td celda2
                celda2.appendChild(textotd);
                //Pone el tr fila como hijo de tabla
                tabla.appendChild(fila);
            }
        </script>
    </head>

    <body>

        
            
                
                    <h2>Ejercicio 11 - UD6</h2>
                
            

            
                
                    <h3>Enunciado</h3>
                    <p class="bg-white">Crea dos input de texto para que el usuario pueda introducir dos valores y al pulsar el botón “crear” se
                        cree un checkbox con el valor interno ( “value” ) indicado y que muestre el texto indicado en “valor”.
                        Algo como lo siguiente :</p>
                    
                
            

            
                
                    <h3>Formulario</h3>
                    <form id="formu">
                        <table id="tablaformu">
                            <tr>
                                <td>Valor</td>
                                <td>
                                    <input type="text" name="texto">
                                </td>
                            </tr>
                            <tr>
                                <td>Valor interno</td>
                                <td>
                                    <input type="text" name="interno">
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <button id="crearTodo" class="btn-danger" type="button">Crear</button>
                                </td>
                            </tr>

                        </table>
                    </form>
                    <button type="button" class="btn btn-dark float-right" onclick="location.reload()">Recargar página</button>
                
            
            
                
                    <h2>Pie de página</h2>
                
            
        

    </body>

    </html>





### 11. Haz lo mismo que en el ejercicio anterior, pero creando opciones (`option`) de una lista desplegable.

#### Código:


    <!-- 7) Crea una tabla de forma dinámica de 10x5 filas cuando el usuario haga click en un botón.-->
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <title>Ejercicio 12 - Tema 6</title>
        <style>
            .cabecera,
            .principal,
            .enunciado,
            .pie {
                padding: 20px;
                margin-top: 20px;
            }
            
            .separa {
                margin: 5px;
            }
        </style>
        <script>
            //Al cargar la página ejecuta la función
            window.onload = pulsaBoton;

            //Crea el evento onclick en el id crearTodo
            function pulsaBoton() {
                document.getElementById("crearTodo").onclick = crear;
            }


            function crear() {
                //Guarda el formulario en una variable
                var formulario = document.getElementById("formu");
                //Guarda el array de inputs en inputs
                var inputs = formulario.getElementsByTagName("input");
                //Guarda el valor de los dos inputs
                var texto = inputs[0].value;
                var valor = inputs[1].value;
                //Guardo el elemento select
                var select = document.getElementById("idselect");
                //Crea un elemento option
                var option = document.createElement("option");
                //Le pone otro atributo type="valor del inputs[1]"
                option.setAttribute("value", valor);
                //Crea un nodo de texto textotd con el texto de inputs[0]
                var textotd = document.createTextNode(texto);
                //Pone el nodo de texto textotd como hijo del td celda2
                option.appendChild(textotd);
                //Pone el option como hijo del select
                select.appendChild(option);

            }
        </script>
    </head>

    <body>

        
            
                
                    <h2>Ejercicio 12 - UD6</h2>
                
            

            
                
                    <h3>Enunciado</h3>
                    <p class="bg-white">Haz lo mismo con “options”, es decir, permitir que el usuario pueda crear botones tipo “option” introduciendo el valor interno (value) y el texto que se mostrará.</p>
                
            

            
                
                    <h3>Formulario</h3>
                    <form id="formu">
                        <table id="tablaformu">
                            <tr>
                                <td>Valor</td>
                                <td>
                                    <input type="text" name="texto">
                                </td>
                            </tr>
                            <tr>
                                <td>Valor interno</td>
                                <td>
                                    <input type="text" name="interno">
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <button id="crearTodo" class="btn-danger" type="button">Crear</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <select id="idselect"></select>
                                </td>
                            </tr>

                        </table>
                    </form>

                
            
            
                
                    <h2>Pie de página</h2>
                
            
        

    </body>

    </html>



Las soluciones usan los estilos de Bootstrap 4 para la maquetación. Para practicar el DOM con corrección automática, prueba los [retos web de easycode](https://easycode.es/retos-html-css.html).
