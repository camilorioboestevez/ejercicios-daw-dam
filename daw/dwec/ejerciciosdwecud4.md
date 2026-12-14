> Versión web con la teoría y el resto de la materia: [https://daw.easycode.es/ejerciciosdwecud4.php](https://daw.easycode.es/ejerciciosdwecud4.php)

# Ejercicios Tema 4: funciones y arrays

Ejercicios resueltos de funciones (parámetros, valores por defecto y `arguments`), números aleatorios, fechas y arrays. Pulsa **Ejecutar** para probar cada solución. La teoría está en [Fundamentos de JavaScript](apuntesdwecfundamentos.php).



### 1. Pide números en bucle hasta que el usuario pulse Cancelar. Comprueba que cada valor es un número y muestra su parte entera y su valor decimal.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Pedir números hasta cancelar</title>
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
    <h1>Pedir números</h1><button id='empezar'>Empezar</button>
    
    <script>
    // Escribe una línea en el recuadro de resultados
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }

    document.getElementById('empezar').addEventListener('click', () => {
      let entrada = prompt('Escribe un número (Cancelar para terminar)');
      while (entrada !== null) {           // prompt devuelve null al pulsar Cancelar
        const numero = Number(entrada.replace(',', '.'));
        if (entrada.trim() === '' || Number.isNaN(numero)) {
          mostrar('"' + entrada + '" no es un número');
        } else {
          mostrar(entrada + ' → entero: ' + Math.trunc(numero) + ', decimal: ' + parseFloat(numero));
        }
        entrada = prompt('Otro número (Cancelar para terminar)');
      }
      mostrar('Fin.');
    });
    </script>
    </body>
    </html>





### 2. Crea una función que reciba un texto y lo escriba en la página como un encabezado \<h1\>.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Escribir un encabezado</title>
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
    
    
    <script>
    // Escribe una línea en el recuadro de resultados
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }

    function escribirTitulo(texto) {
      const h1 = document.createElement('h1');
      h1.textContent = texto;
      document.getElementById('zona').append(h1);
    }

    escribirTitulo('CAPÍTULO');
    mostrar('Se ha añadido un <h1> con el texto "CAPÍTULO".');
    </script>
    </body>
    </html>





### 3. Crea una función que devuelva el número π con dos decimales, usando la constante `Math.PI`.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Pi con dos decimales</title>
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
    <h1>Número π</h1>
    
    <script>
    // Escribe una línea en el recuadro de resultados
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }

    function piConDosDecimales() {
      // toFixed devuelve un texto; Number lo convierte otra vez en número
      return Number(Math.PI.toFixed(2));
    }

    mostrar('Math.PI = ' + Math.PI);
    mostrar('Con dos decimales: ' + piConDosDecimales());
    </script>
    </body>
    </html>





### 4. Crea una función que reciba el número de un DNI y devuelva su letra, o una cadena vacía si el número no es válido.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Letra del DNI</title>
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
    <h1>Letra del DNI</h1>
    <label>Número <input id="dni" inputmode="numeric" maxlength="8" value="12345678"></label>
    <button id="calcular">Calcular</button>
    
    <script>
    // Escribe una línea en el recuadro de resultados
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }

    function letraDni(numero) {
      const letras = 'TRWAGMYFPDXBNJZSQVHLCKE';
      const n = Number(numero);
      // Debe ser un entero entre 0 y 99.999.999
      if (!Number.isInteger(n) || n < 0 || n > 99999999 || String(numero).trim() === '') return '';
      return letras[n % 23];        // el resto de dividir entre 23 da la posición de la letra
    }

    document.getElementById('calcular').addEventListener('click', () => {
      const valor = document.getElementById('dni').value;
      const letra = letraDni(valor);
      mostrar(letra ? valor + '-' + letra : '"' + valor + '" no es un número de DNI válido');
    });
    </script>
    </body>
    </html>

**Cómo se calcula la letra:** se divide el número entre 23 y el resto indica la posición en la cadena «TRWAGMYFPDXBNJZSQVHLCKE».





### 5. Crea una función que reciba un precio y lo devuelva con el 21 % de IVA, redondeado a dos decimales.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Precio con IVA del 21 %</title>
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
    <h1>Precio con IVA</h1>
    <label>Precio sin IVA <input id="precio" type="number" step="0.01" value="100"></label>
    <button id="calcular">Calcular</button>
    
    <script>
    // Escribe una línea en el recuadro de resultados
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }

    function conIva(precio) {
      return Math.round(precio * 1.21 * 100) / 100;
    }

    document.getElementById('calcular').addEventListener('click', () => {
      const precio = Number(document.getElementById('precio').value);
      mostrar(precio + ' € + 21 % IVA = ' + conIva(precio).toFixed(2) + ' €');
    });
    </script>
    </body>
    </html>





### 6. Crea una función que reciba un precio y un porcentaje de IVA y devuelva el precio final con dos decimales.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Precio con el IVA indicado</title>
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
    <h1>Precio con IVA</h1>
    <label>Precio <input id="precio" type="number" step="0.01" value="50"></label>
    <label>IVA % <input id="iva" type="number" value="10"></label>
    <button id="calcular">Calcular</button>
    
    <script>
    // Escribe una línea en el recuadro de resultados
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }

    function conIva(precio, iva) {
      return Math.round(precio * (1 + iva / 100) * 100) / 100;
    }

    document.getElementById('calcular').addEventListener('click', () => {
      const precio = Number(document.getElementById('precio').value);
      const iva = Number(document.getElementById('iva').value);
      mostrar(precio + ' € con ' + iva + ' % de IVA = ' + conIva(precio, iva).toFixed(2) + ' €');
    });
    </script>
    </body>
    </html>





### 7. Modifica la función anterior para que, si no se indica el IVA, use un 10 % por defecto.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>IVA por defecto</title>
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
    <h1>Parámetro por defecto</h1>
    
    <script>
    // Escribe una línea en el recuadro de resultados
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }

    // Si la llamada no incluye el segundo argumento, iva vale 10
    function conIva(precio, iva = 10) {
      return Math.round(precio * (1 + iva / 100) * 100) / 100;
    }

    mostrar('conIva(100)     → ' + conIva(100));
    mostrar('conIva(100, 21) → ' + conIva(100, 21));
    mostrar('conIva(100, 4)  → ' + conIva(100, 4));
    </script>
    </body>
    </html>





### 8. Crea una función que reciba un texto y lo devuelva al revés.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Texto al revés</title>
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
    <h1>Dar la vuelta a un texto</h1>
    <input id="texto" value="Hola, mundo"> <button id="girar">Dar la vuelta</button>
    
    <script>
    // Escribe una línea en el recuadro de resultados
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }

    function alReves(texto) {
      let resultado = '';
      for (let i = texto.length - 1; i >= 0; i--) resultado += texto[i];
      return resultado;
      // Versión corta: return [...texto].reverse().join('');
    }

    document.getElementById('girar').addEventListener('click', () => {
      mostrar(alReves(document.getElementById('texto').value));
    });
    </script>
    </body>
    </html>





### 9. Crea una función que devuelva el texto que hay entre paréntesis dentro de una cadena, o una cadena vacía si no hay paréntesis.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Texto entre paréntesis</title>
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
    <h1>Entre paréntesis</h1>
    <input id="texto" size="40" value="Madrid (capital de España)"> <button id="buscar">Buscar</button>
    
    <script>
    // Escribe una línea en el recuadro de resultados
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }

    function entreParentesis(texto) {
      const inicio = texto.indexOf('(');
      const fin = texto.indexOf(')', inicio + 1);
      if (inicio === -1 || fin === -1) return '';
      return texto.slice(inicio + 1, fin);
    }

    document.getElementById('buscar').addEventListener('click', () => {
      const r = entreParentesis(document.getElementById('texto').value);
      mostrar(r ? 'Encontrado: "' + r + '"' : 'No hay texto entre paréntesis');
    });
    </script>
    </body>
    </html>





### 10. Crea una función que reciba un texto y un modo: con el modo 1 devuelve lo que hay entre paréntesis y con el modo 2 lo que hay entre \< y \>. Por defecto usará el modo 1.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Texto entre delimitadores</title>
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
    <h1>Entre delimitadores</h1>
    
    <script>
    // Escribe una línea en el recuadro de resultados
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }

    function entre(texto, modo = 1) {
      const [abre, cierra] = modo === 2 ? ['<', '>'] : ['(', ')'];
      const inicio = texto.indexOf(abre);
      const fin = texto.indexOf(cierra, inicio + 1);
      return (inicio === -1 || fin === -1) ? '' : texto.slice(inicio + 1, fin);
    }

    const ejemplo = 'Nota (importante) para <Ana>';
    mostrar('Texto: ' + ejemplo);
    mostrar('entre(texto)    → "' + entre(ejemplo) + '"');
    mostrar('entre(texto, 2) → "' + entre(ejemplo, 2) + '"');
    </script>
    </body>
    </html>





### 11. Crea una función que devuelva un número entero aleatorio entre un mínimo y un máximo (ambos incluidos), por defecto entre 1 y 100.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Número aleatorio entre dos valores</title>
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
    <h1>Aleatorios</h1><button id='otra'>Generar otra vez</button>
    
    <script>
    // Escribe una línea en el recuadro de resultados
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }

    function aleatorio(min = 1, max = 100) {
      // Math.random() da un valor en [0, 1); lo escalamos al rango y redondeamos hacia abajo
      return Math.floor(Math.random() * (max - min + 1)) + min;
    }

    function demo() {
      document.getElementById('resultado').textContent = '';
      mostrar('aleatorio()      → ' + aleatorio());
      mostrar('aleatorio(1, 6)  → ' + aleatorio(1, 6) + '  (un dado)');
      mostrar('aleatorio(-5, 5) → ' + aleatorio(-5, 5));
    }
    demo();
    document.getElementById('otra').addEventListener('click', demo);
    </script>
    </body>
    </html>





### 12. Crea una función que reciba una fecha y un formato y devuelva la fecha como texto: formato 1, «martes, 12 de abril de 2015»; formato 2, «12/04/2015 18:14 h». Por defecto usará el formato 1.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Formatear una fecha</title>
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
    <h1>Fechas</h1>
    
    <script>
    // Escribe una línea en el recuadro de resultados
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }

    const DIAS = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];
    const MESES = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio',
                   'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    const dos = n => String(n).padStart(2, '0');

    function formatearFecha(fecha, formato = 1) {
      if (formato === 2) {
        return dos(fecha.getDate()) + '/' + dos(fecha.getMonth() + 1) + '/' + fecha.getFullYear() +
               ' ' + dos(fecha.getHours()) + ':' + dos(fecha.getMinutes()) + ' h';
      }
      return DIAS[fecha.getDay()] + ', ' + fecha.getDate() + ' de ' + MESES[fecha.getMonth()] +
             ' de ' + fecha.getFullYear();
    }

    const ahora = new Date();
    mostrar('Formato 1: ' + formatearFecha(ahora));
    mostrar('Formato 2: ' + formatearFecha(ahora, 2));
    mostrar('Otra fecha: ' + formatearFecha(new Date(2015, 3, 12, 18, 14)));
    </script>
    </body>
    </html>





### 13. Genera 100 números aleatorios distintos entre 1 y 1000, guárdalos en un array, ordénalos y comprueba que no hay ninguno repetido.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>100 aleatorios sin repetir</title>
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
    <h1>Sin repetidos</h1>
    
    <script>
    // Escribe una línea en el recuadro de resultados
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }

    const aleatorio = (min, max) => Math.floor(Math.random() * (max - min + 1)) + min;

    const numeros = [];
    while (numeros.length < 100) {
      const n = aleatorio(1, 1000);
      if (!numeros.includes(n)) numeros.push(n);   // solo lo guardamos si no estaba
    }

    // sort sin función compara como texto ("100" < "9"), por eso le pasamos una resta
    numeros.sort((a, b) => a - b);

    let repetidos = 0;
    for (let i = 1; i < numeros.length; i++) {
      if (numeros[i] === numeros[i - 1]) repetidos++;
    }
    mostrar(numeros.join(', '));
    mostrar('\nCantidad: ' + numeros.length + ' · Repetidos: ' + repetidos);
    </script>
    </body>
    </html>





### 14. Crea una función que genere una contraseña aleatoria de la longitud indicada (8 por defecto) con letras mayúsculas, minúsculas y dígitos.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Generar una contraseña</title>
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
    <h1>Contraseña aleatoria</h1>
    <label>Longitud <input id="largo" type="number" min="4" max="64" value="12"></label>
    <button id="generar">Generar</button>
    
    <script>
    // Escribe una línea en el recuadro de resultados
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }

    function generarClave(longitud = 8) {
      const caracteres = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
      let clave = '';
      for (let i = 0; i < longitud; i++) {
        clave += caracteres[Math.floor(Math.random() * caracteres.length)];
      }
      return clave;
    }

    document.getElementById('generar').addEventListener('click', () => {
      mostrar(generarClave(Number(document.getElementById('largo').value) || 8));
    });
    // Para contraseñas reales usa crypto.getRandomValues, que es criptográficamente seguro
    </script>
    </body>
    </html>





### 15. Repite el ejercicio 10, pero leyendo los parámetros con el objeto `arguments` en lugar de nombrarlos.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Usar arguments</title>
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
    <h1>El objeto arguments</h1>
    
    <script>
    // Escribe una línea en el recuadro de resultados
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }

    function entre() {
      // arguments contiene todo lo que se pasó a la función, aunque no tenga nombre
      const texto = arguments[0] || '';
      const modo = arguments.length > 1 ? arguments[1] : 1;
      const [abre, cierra] = modo === 2 ? ['<', '>'] : ['(', ')'];
      const inicio = texto.indexOf(abre);
      const fin = texto.indexOf(cierra, inicio + 1);
      return (inicio === -1 || fin === -1) ? '' : texto.slice(inicio + 1, fin);
    }

    const ejemplo = 'Recoger el pedido (mañana) en <tienda centro>';
    mostrar('Argumentos: 1 → "' + entre(ejemplo) + '"');
    mostrar('Argumentos: 2 → "' + entre(ejemplo, 2) + '"');
    // Hoy se prefiere la sintaxis de parámetros rest: function entre(...args)
    </script>
    </body>
    </html>





### 16. Crea una función que redondee un número a dos decimales y úsala para reescribir la función del ejercicio 6.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Redondear a dos decimales</title>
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
    <h1>Reutilizar funciones</h1>
    
    <script>
    // Escribe una línea en el recuadro de resultados
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }

    function dosDecimales(numero) {
      return Math.round(numero * 100) / 100;
    }

    function conIva(precio, iva) {
      return dosDecimales(precio * (1 + iva / 100));
    }

    mostrar('dosDecimales(3.14159) → ' + dosDecimales(3.14159));
    mostrar('dosDecimales(1.005)   → ' + dosDecimales(1.005) + '  (los decimales en binario no son exactos)');
    mostrar('conIva(19.99, 21)     → ' + conIva(19.99, 21));
    </script>
    </body>
    </html>





### 17. Añade a los arrays, con `prototype`, un método que pase cada elemento a mayúsculas y les dé la vuelta.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Método propio en Array.prototype</title>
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
    <h1>Ampliar Array</h1>
    
    <script>
    // Escribe una línea en el recuadro de resultados
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }

    // Todos los arrays heredan de Array.prototype, así que el método estará en todos
    Array.prototype.mayusculasAlReves = function () {
      return this.map(elemento => String(elemento).toUpperCase()).reverse();
    };

    const frutas = ['pera', 'manzana', 'kiwi'];
    mostrar(JSON.stringify(frutas) + ' → ' + JSON.stringify(frutas.mayusculasAlReves()));
    mostrar('El array original no cambia: ' + JSON.stringify(frutas));
    // Ampliar objetos nativos sirve para aprender, pero en proyectos reales es mejor evitarlo
    </script>
    </body>
    </html>





### 18. Comprueba si los paréntesis de un texto están bien cerrados usando un array como pila: se añade un elemento con cada «(» y se quita uno con cada «)».

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Paréntesis equilibrados</title>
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
    <h1>¿Paréntesis correctos?</h1>
    <input id="texto" size="40" value="Ana (y Luis (de Vigo)) llegan"> <button id="comprobar">Comprobar</button>
    
    <script>
    // Escribe una línea en el recuadro de resultados
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }

    function parentesisCorrectos(texto) {
      const pila = [];
      for (const caracter of texto) {
        if (caracter === '(') {
          pila.push(caracter);
        } else if (caracter === ')') {
          if (pila.length === 0) return false;   // se cierra uno que no se había abierto
          pila.pop();
        }
      }
      return pila.length === 0;                   // si sobra alguno, falta cerrarlo
    }

    document.getElementById('comprobar').addEventListener('click', () => {
      const texto = document.getElementById('texto').value;
      mostrar('"' + texto + '" → ' + (parentesisCorrectos(texto) ? 'correcto' : 'incorrecto'));
    });
    mostrar('"Ana ( Luis )) y (( Eva )" → ' + (parentesisCorrectos('Ana ( Luis )) y (( Eva )') ? 'correcto' : 'incorrecto'));
    </script>
    </body>
    </html>





### 19. Ordena alfabéticamente una lista de 50 nombres y después repártelos al azar en una tabla de 10 filas y 5 columnas.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Repartir alumnos al azar</title>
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
    <h1>Distribución de la clase</h1><button id='repartir'>Repartir de nuevo</button>
    
    <script>
    // Escribe una línea en el recuadro de resultados
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }

    const nombres = ('Abril Adrián Aitana Alba Alejandro Álex Alma Álvaro Ana Ángel Bruno Carla Carlos Claudia ' +
      'Daniel David Diego Elena Emma Eric Gabriel Hugo Iker Inés Irene Iván Jaime Javier Jorge Julia Laura Leo ' +
      'Lucas Lucía Manuel Marco Marta Mateo Martín Nora Olivia Pablo Paula Rubén Sara Sofía Thiago Valeria Vega Zoe').split(' ');

    nombres.sort((a, b) => a.localeCompare(b, 'es'));   // orden alfabético con acentos
    mostrar('Orden alfabético: ' + nombres.join(', '));

    // Mezcla de Fisher-Yates: intercambia cada posición con otra al azar
    function mezclar(lista) {
      const copia = [...lista];
      for (let i = copia.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [copia[i], copia[j]] = [copia[j], copia[i]];
      }
      return copia;
    }

    function repartir() {
      const mezcla = mezclar(nombres);
      const tabla = document.createElement('table');
      for (let f = 0; f < 10; f++) {
        const fila = tabla.insertRow();
        for (let c = 0; c < 5; c++) fila.insertCell().textContent = mezcla[f * 5 + c];
      }
      document.getElementById('zona').replaceChildren(tabla);
    }
    repartir();
    document.getElementById('repartir').addEventListener('click', repartir);
    </script>
    </body>
    </html>





### 20. Crea dos arrays de 10 números aleatorios y ordénalos. Después construye un tercer array de 20 elementos ordenado, mezclando los dos mientras los recorres (sin ordenarlo al final).

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Mezclar dos arrays ordenados</title>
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
    <h1>Mezcla ordenada</h1>
    
    <script>
    // Escribe una línea en el recuadro de resultados
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }

    const aleatorio = (min, max) => Math.floor(Math.random() * (max - min + 1)) + min;
    const a = Array.from({ length: 10 }, () => aleatorio(1, 100)).sort((x, y) => x - y);
    const b = Array.from({ length: 10 }, () => aleatorio(1, 100)).sort((x, y) => x - y);

    // Dos índices, uno por array: en cada paso copiamos el menor de los dos elementos actuales
    const mezcla = [];
    let i = 0, j = 0;
    while (i < a.length && j < b.length) {
      if (a[i] <= b[j]) mezcla.push(a[i++]);
      else mezcla.push(b[j++]);
    }
    // Lo que quede en uno de los dos ya está ordenado
    while (i < a.length) mezcla.push(a[i++]);
    while (j < b.length) mezcla.push(b[j++]);

    mostrar('A: ' + a.join(', '));
    mostrar('B: ' + b.join(', '));
    mostrar('Mezcla: ' + mezcla.join(', '));
    </script>
    </body>
    </html>





### 21. Programa la reserva de butacas de un cine de 13 filas y 20 columnas: muestra la sala con las butacas ocupadas, permite elegir fila y columna, avisa si ya está ocupada, confirma la reserva y lista las reservadas.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Reserva de butacas</title>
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
    <h1>Cine</h1>
    <p>Pulsa una butaca libre para reservarla.</p>
    
    <button id="listar" class="sec">Ver reservadas</button>
    
    <script>
    // Escribe una línea en el recuadro de resultados
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }

    const FILAS = 13, COLUMNAS = 20;
    // Matriz de 13 × 20 con false (libre) en todas las posiciones
    const sala = Array.from({ length: FILAS }, () => Array(COLUMNAS).fill(false));

    // Unas cuantas butacas ocupadas de ejemplo
    for (let k = 0; k < 25; k++) {
      sala[Math.floor(Math.random() * FILAS)][Math.floor(Math.random() * COLUMNAS)] = true;
    }

    function pintarSala() {
      const tabla = document.createElement('table');
      sala.forEach((fila, f) => {
        const tr = tabla.insertRow();
        tr.insertCell().textContent = f + 1;
        fila.forEach((ocupada, c) => {
          const td = tr.insertCell();
          td.textContent = ocupada ? '■' : '□';
          td.title = 'Fila ' + (f + 1) + ', butaca ' + (c + 1);
          td.style.cursor = ocupada ? 'not-allowed' : 'pointer';
          td.style.color = ocupada ? '#dc2626' : '#16a34a';
          td.addEventListener('click', () => reservar(f, c));
        });
      });
      document.getElementById('sala').replaceChildren(tabla);
    }

    function reservar(f, c) {
      if (sala[f][c]) {
        mostrar('La fila ' + (f + 1) + ', butaca ' + (c + 1) + ' ya está ocupada');
        return;
      }
      if (confirm('¿Reservar la fila ' + (f + 1) + ', butaca ' + (c + 1) + '?')) {
        sala[f][c] = true;
        mostrar('Reservada: fila ' + (f + 1) + ', butaca ' + (c + 1));
        pintarSala();
      }
    }

    document.getElementById('listar').addEventListener('click', () => {
      const lista = [];
      sala.forEach((fila, f) => fila.forEach((ocupada, c) => { if (ocupada) lista.push((f + 1) + '-' + (c + 1)); }));
      mostrar('Butacas ocupadas (' + lista.length + '): ' + lista.join(', '));
    });
    pintarSala();
    </script>
    </body>
    </html>





### 22. Pide una frase y crea un array con sus palabras. Muestra cuántas hay, la primera y la última, el array ordenado de la A a la Z y de la Z a la A, y todas en mayúsculas.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Analizar las palabras de una frase</title>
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
    <h1>Palabras</h1>
    <input id="frase" size="45" value="el perro de san roque no tiene rabo"> <button id="analizar">Analizar</button>
    
    <script>
    // Escribe una línea en el recuadro de resultados
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }

    document.getElementById('analizar').addEventListener('click', () => {
      // split con una expresión regular separa por uno o más espacios
      const palabras = document.getElementById('frase').value.trim().split(/\s+/).filter(Boolean);
      document.getElementById('resultado').textContent = '';
      if (palabras.length === 0) { mostrar('Escribe alguna palabra'); return; }

      const az = [...palabras].sort((a, b) => a.localeCompare(b, 'es'));   // copia para no tocar el original
      mostrar('Número de palabras: ' + palabras.length);
      mostrar('Primera: ' + palabras[0] + ' · Última: ' + palabras[palabras.length - 1]);
      mostrar('A-Z: ' + az.join(', '));
      mostrar('Z-A: ' + [...az].reverse().join(', '));
      mostrar('Mayúsculas: ' + palabras.map(p => p.toUpperCase()).join(' '));
    });
    </script>
    </body>
    </html>



Para practicar con corrección automática, prueba los [retos de JavaScript de easycode](https://easycode.es/retos.html).
