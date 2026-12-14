> Versión web con la teoría y el resto de la materia: [https://daw.easycode.es/ejerciciosdwecud6.php](https://daw.easycode.es/ejerciciosdwecud6.php)

# Ejercicios Tema 6: el DOM

Ejercicios resueltos para leer y modificar una página con JavaScript: recorrer nodos y atributos, crear elementos al pulsar un botón y trabajar con tablas, formularios y listas. Pulsa **Ejecutar** para probar cada uno. La teoría está en [JavaScript en el navegador: el DOM](apuntesdwecdom.php) y [eventos](apuntesdweceventos.php).



### 1. Recorre todos los nodos de la página y muéstralos con su tipo, sangrados según su profundidad, al pulsar un botón. Debe servir para cualquier página.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Recorrer los nodos de la página</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Árbol de nodos</h1>
    <p>Esta página tiene un <strong>título</strong>, un párrafo con <em>énfasis</em> y una lista:</p>
    <ul><li>Primero</li><li>Segundo</li></ul>
    <button id="ver">Ver los nodos</button>
    
    <script>
    // Nombres legibles de los tipos de nodo más habituales
    const TIPOS = { 1: 'elemento', 3: 'texto', 8: 'comentario' };

    // Devuelve una línea por nodo, sangrada según su profundidad
    function describir(nodo, nivel, lineas) {
      // Los textos que solo tienen espacios y saltos de línea no aportan nada
      if (nodo.nodeType === 3 && nodo.textContent.trim() === '') return;
      const sangria = '  '.repeat(nivel);
      lineas.push(sangria + nodo.nodeName + ' (' + (TIPOS[nodo.nodeType] || nodo.nodeType) + ')');
      for (const hijo of nodo.childNodes) describir(hijo, nivel + 1, lineas);
    }

    document.getElementById('ver').addEventListener('click', () => {
      const lineas = [];
      describir(document.body, 0, lineas);
      document.getElementById('resultado').textContent = lineas.join('\n');
    });
    </script>
    </body>
    </html>





### 2. Muestra, al pulsar un botón, todos los atributos de cada elemento de la página con su valor.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Mostrar los atributos de cada elemento</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1 id="titulo" class="grande">Atributos</h1>
    <p lang="es" title="Párrafo de ejemplo">Un enlace a <a href="https://easycode.es" target="_blank" rel="noopener">easycode</a>.</p>
    <input type="text" name="nombre" placeholder="Tu nombre" maxlength="20">
    <button id="ver">Ver los atributos</button>
    
    <script>
    document.getElementById('ver').addEventListener('click', () => {
      const lineas = [];
      // querySelectorAll('*') devuelve todos los elementos del documento, en orden
      for (const el of document.body.querySelectorAll('*')) {
        if (el.attributes.length === 0) continue;
        const pares = [...el.attributes].map(at => at.name + '="' + at.value + '"');
        lineas.push('<' + el.tagName.toLowerCase() + '> ' + pares.join(' '));
      }
      document.getElementById('resultado').textContent = lineas.join('\n');
    });
    </script>
    </body>
    </html>





### 3. Lista, al pulsar un botón, todos los enlaces de la página con su texto y su dirección.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Listar los enlaces de la página</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Enlaces</h1>
    <nav>
      <a href="https://easycode.es">easycode</a> ·
      <a href="https://tutobasico.com">Tutobásico</a> ·
      <a href="https://daw.easycode.es">Apuntes DAW</a> ·
      <a href="https://developer.mozilla.org/es/">MDN</a>
    </nav>
    <button id="ver">Listar enlaces</button>
    
    <script>
    document.getElementById('ver').addEventListener('click', () => {
      // document.links contiene los <a> y <area> que tienen href
      const lista = [...document.links].map((a, i) => (i + 1) + '. ' + a.textContent + ' → ' + a.href);
      document.getElementById('resultado').textContent =
        lista.length + ' enlaces encontrados:\n' + lista.join('\n');
    });
    </script>
    </body>
    </html>





### 4. Colorea de forma distinta las filas pares e impares de una tabla de al menos 10 filas, de dos maneras: cambiando el color de fondo con `style` y asignando una clase. Las funciones solo deben necesitar el id de la tabla.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Colorear filas pares e impares</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Filas alternas</h1>
    <button id="estilo">Colorear con style</button>
    <button id="clase">Colorear con class</button>
    <button id="quitar" class="sec">Quitar colores</button>
    <table id="datos"></table>
    <script>
    const tabla = document.getElementById('datos');

    // Rellenamos la tabla de ejemplo con 12 filas
    for (let i = 1; i <= 12; i++) {
      const fila = tabla.insertRow();
      fila.insertCell().textContent = 'Fila ' + i;
      fila.insertCell().textContent = 'Dato ' + (i * 7);
    }

    // Forma 1: cambiar backgroundColor directamente. Sirve para cualquier tabla por su id
    function colorearConEstilo(idTabla) {
      const filas = document.getElementById(idTabla).rows;
      for (let i = 0; i < filas.length; i++) {
        filas[i].style.backgroundColor = (i % 2 === 0) ? '#dbeafe' : '#fef3c7';
      }
    }

    // Forma 2: asignar una clase y dejar el color al CSS
    function colorearConClase(idTabla) {
      const filas = document.getElementById(idTabla).rows;
      for (let i = 0; i < filas.length; i++) {
        filas[i].style.backgroundColor = '';
        filas[i].className = (i % 2 === 0) ? 'par' : 'impar';
      }
    }

    function quitarColores(idTabla) {
      for (const fila of document.getElementById(idTabla).rows) {
        fila.style.backgroundColor = '';
        fila.className = '';
      }
    }

    document.getElementById('estilo').addEventListener('click', () => colorearConEstilo('datos'));
    document.getElementById('clase').addEventListener('click', () => colorearConClase('datos'));
    document.getElementById('quitar').addEventListener('click', () => quitarColores('datos'));
    </script>
    </body>
    </html>





### 5. Crea, al pulsar un botón, un `div` nuevo con varios párrafos.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Crear un div con párrafos</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Párrafos nuevos</h1>
    <button id="crear">Crear bloque</button>
    
    <script>
    const textos = [
      'Este bloque no existía al cargar la página.',
      'Cada párrafo se crea con createElement y se añade con append.',
      'Si pulsas otra vez, se añade un bloque nuevo debajo.'
    ];
    let bloques = 0;

    document.getElementById('crear').addEventListener('click', () => {
      bloques++;
      const div = document.createElement('div');
      div.className = 'resultado';
      const titulo = document.createElement('strong');
      titulo.textContent = 'Bloque ' + bloques;
      div.append(titulo);
      for (const texto of textos) {
        const p = document.createElement('p');
        p.textContent = texto;
        div.append(p);
      }
      document.getElementById('zona').append(div);
    });
    </script>
    </body>
    </html>





### 6. Crea un formulario con un campo de teléfono y un botón «+» que añada otro campo de teléfono cada vez que se pulse, sin límite.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Añadir campos de teléfono</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Contacto</h1>
    <form id="form">
      <p><label>Nombre <input name="nombre" required></label></p>
      
        <p><label>Teléfono 1 <input type="tel" name="telefono[]"></label></p>
      
      <button type="button" id="mas" title="Añadir otro teléfono">+</button>
      <button type="submit">Enviar</button>
    </form>
    
    <script>
    const contenedor = document.getElementById('telefonos');

    document.getElementById('mas').addEventListener('click', () => {
      const numero = contenedor.querySelectorAll('input').length + 1;
      const p = document.createElement('p');
      const label = document.createElement('label');
      const input = document.createElement('input');
      input.type = 'tel';
      input.name = 'telefono[]';
      label.append('Teléfono ' + numero + ' ', input);
      p.append(label);
      contenedor.append(p);   // queda justo antes del botón +, que está fuera del contenedor
      input.focus();
    });

    // En lugar de enviar, mostramos lo que se mandaría
    document.getElementById('form').addEventListener('submit', e => {
      e.preventDefault();
      const datos = new FormData(e.target);
      const tels = datos.getAll('telefono[]').filter(t => t.trim() !== '');
      document.getElementById('resultado').textContent =
        'Nombre: ' + datos.get('nombre') + '\nTeléfonos: ' + (tels.join(', ') || 'ninguno');
    });
    </script>
    </body>
    </html>





### 7. Crea una tabla de 10 filas y 5 columnas al pulsar un botón.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Crear una tabla al pulsar un botón</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Tabla dinámica</h1>
    <button id="crear">Crear tabla de 10 × 5</button>
    
    <script>
    function crearTabla(filas, columnas) {
      const tabla = document.createElement('table');
      for (let f = 1; f <= filas; f++) {
        const tr = tabla.insertRow();
        for (let c = 1; c <= columnas; c++) {
          tr.insertCell().textContent = 'F' + f + ' C' + c;
        }
      }
      return tabla;
    }

    document.getElementById('crear').addEventListener('click', () => {
      // replaceChildren sustituye la tabla anterior si se pulsa varias veces
      document.getElementById('zona').replaceChildren(crearTabla(10, 5));
    });
    </script>
    </body>
    </html>





### 8. Añade al ejercicio anterior un botón que coloree las filas impares de la tabla creada.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Colorear las filas impares de una tabla creada</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Tabla dinámica con filas impares</h1>
    <button id="crear">Crear tabla</button>
    <button id="impares" disabled>Colorear impares</button>
    
    <script>
    const botonImpares = document.getElementById('impares');

    document.getElementById('crear').addEventListener('click', () => {
      const tabla = document.createElement('table');
      tabla.id = 'tabla';
      for (let f = 1; f <= 10; f++) {
        const tr = tabla.insertRow();
        for (let c = 1; c <= 5; c++) tr.insertCell().textContent = f + '·' + c;
      }
      document.getElementById('zona').replaceChildren(tabla);
      botonImpares.disabled = false;   // ya hay tabla que colorear
    });

    botonImpares.addEventListener('click', () => {
      const filas = document.getElementById('tabla').rows;
      // La fila 1 está en la posición 0, así que las impares son las de índice par
      for (let i = 0; i < filas.length; i += 2) filas[i].classList.add('impar');
    });
    </script>
    </body>
    </html>





### 9. Crea dos listas de selección múltiple y cuatro botones para mover elementos entre ellas: los seleccionados o todos, en ambos sentidos.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Mover elementos entre dos listas</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Elige tus asignaturas</h1>
    
      <select id="origen" multiple size="8">
        <option>DWEC</option><option>DWES</option><option>DIW</option><option>DAW</option>
        <option>EIE</option><option>FOL</option><option>Bases de datos</option><option>Programación</option>
      </select>
      
        <button id="uno" title="Pasar los seleccionados">&gt;</button>
        <button id="todos" title="Pasar todos">&gt;&gt;</button>
        <button id="volver" title="Devolver los seleccionados">&lt;</button>
        <button id="volverTodos" title="Devolver todos">&lt;&lt;</button>
      
      <select id="destino" multiple size="8"></select>
    
    <script>
    const origen = document.getElementById('origen');
    const destino = document.getElementById('destino');

    // Mover un option a otra lista lo quita de la primera automáticamente
    function mover(desde, hasta, soloSeleccionados) {
      const opciones = soloSeleccionados ? [...desde.selectedOptions] : [...desde.options];
      for (const op of opciones) {
        op.selected = false;
        hasta.append(op);
      }
    }

    document.getElementById('uno').addEventListener('click', () => mover(origen, destino, true));
    document.getElementById('todos').addEventListener('click', () => mover(origen, destino, false));
    document.getElementById('volver').addEventListener('click', () => mover(destino, origen, true));
    document.getElementById('volverTodos').addEventListener('click', () => mover(destino, origen, false));

    // Doble clic en una opción también la mueve
    origen.addEventListener('dblclick', () => mover(origen, destino, true));
    destino.addEventListener('dblclick', () => mover(destino, origen, true));
    </script>
    </body>
    </html>





### 10. Con dos campos de texto (valor interno y texto visible) y un botón «Crear», añade un checkbox nuevo con esos datos.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Crear checkboxes desde un formulario</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Nuevo checkbox</h1>
    <p><label>Valor interno <input id="valor" placeholder="por ejemplo, js"></label></p>
    <p><label>Texto visible <input id="texto" placeholder="por ejemplo, JavaScript"></label></p>
    <button id="crear">Crear</button>
    <fieldset style="margin-top:.75rem"><legend>Opciones creadas</legend></fieldset>
    <button id="ver" class="sec">Ver marcados</button>
    
    <script>
    const valor = document.getElementById('valor');
    const texto = document.getElementById('texto');

    document.getElementById('crear').addEventListener('click', () => {
      if (!valor.value.trim() || !texto.value.trim()) {
        alert('Rellena el valor y el texto');
        return;
      }
      const label = document.createElement('label');
      const check = document.createElement('input');
      check.type = 'checkbox';
      check.value = valor.value.trim();
      label.append(check, ' ' + texto.value.trim());
      label.style.display = 'block';
      document.getElementById('lista').append(label);
      valor.value = texto.value = '';
      valor.focus();
    });

    document.getElementById('ver').addEventListener('click', () => {
      const marcados = [...document.querySelectorAll('#lista input:checked')].map(c => c.value);
      document.getElementById('resultado').textContent = 'Valores marcados: ' + (marcados.join(', ') || 'ninguno');
    });
    </script>
    </body>
    </html>





### 11. Haz lo mismo que en el ejercicio anterior, pero añadiendo opciones a una lista desplegable.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Crear opciones de una lista desplegable</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Nueva opción</h1>
    <p><label>Valor interno <input id="valor" placeholder="por ejemplo, es"></label></p>
    <p><label>Texto visible <input id="texto" placeholder="por ejemplo, España"></label></p>
    <button id="crear">Crear</button>
    <p><label>Lista: <select id="lista"><option value="">— elige —</option></select></label></p>
    
    <script>
    const valor = document.getElementById('valor');
    const texto = document.getElementById('texto');
    const lista = document.getElementById('lista');

    document.getElementById('crear').addEventListener('click', () => {
      if (!valor.value.trim() || !texto.value.trim()) {
        alert('Rellena el valor y el texto');
        return;
      }
      // El constructor Option recibe primero el texto y después el value
      lista.add(new Option(texto.value.trim(), valor.value.trim()));
      valor.value = texto.value = '';
      valor.focus();
    });

    lista.addEventListener('change', () => {
      const op = lista.selectedOptions[0];
      document.getElementById('resultado').textContent = op.value ? 'value = "' + op.value + '", texto = "' + op.text + '"' : '';
    });
    </script>
    </body>
    </html>



Para practicar con corrección automática, prueba los [retos de JavaScript de easycode](https://easycode.es/retos.html).
