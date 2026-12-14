> Versión web con la teoría y el resto de la materia: [https://daw.easycode.es/ejerciciosdwecud2.php](https://daw.easycode.es/ejerciciosdwecud2.php)

# Ejercicios Tema 2: condicionales y bucles

Ejercicios resueltos para practicar `if`, el operador ternario y los bucles `while`, `do…while` y `for`, pidiendo datos con `prompt` o con campos de formulario. Pulsa **Ejecutar** para probar cada uno. La teoría está en [Fundamentos de JavaScript](apuntesdwecfundamentos.php).



### 1. Pide la edad y, si es mayor de edad, muestra «Puede votar». Comprueba que lo introducido es un número.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>¿Puede votar?</title>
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
    <h1>Edad para votar</h1><button id='go'>Empezar</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    // Pide un número con prompt hasta que sea válido. Devuelve null si se cancela
    function pedirNumero(mensaje) {
      while (true) {
        const entrada = prompt(mensaje);
        if (entrada === null) return null;
        const n = Number(entrada.replace(',', '.'));
        if (entrada.trim() !== '' && !Number.isNaN(n)) return n;
        alert('"' + entrada + '" no es un número. Inténtalo de nuevo.');
      }
    }

    document.getElementById('go').addEventListener('click', () => {
      const edad = pedirNumero('¿Cuántos años tienes?');
      if (edad === null) return mostrar('Cancelado');
      mostrar(edad >= 18 ? edad + ' años: puede votar' : edad + ' años: todavía no puede votar');
    });
    </script>
    </body>
    </html>





### 2. Pide la edad y comprueba que está entre 1 y 150 años; si no, avisa. Comprueba que lo introducido es un número.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Edad en un rango</title>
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
    <h1>Edad válida</h1><button id='go'>Empezar</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    // Pide un número con prompt hasta que sea válido. Devuelve null si se cancela
    function pedirNumero(mensaje) {
      while (true) {
        const entrada = prompt(mensaje);
        if (entrada === null) return null;
        const n = Number(entrada.replace(',', '.'));
        if (entrada.trim() !== '' && !Number.isNaN(n)) return n;
        alert('"' + entrada + '" no es un número. Inténtalo de nuevo.');
      }
    }

    document.getElementById('go').addEventListener('click', () => {
      const edad = pedirNumero('Edad (de 1 a 150)');
      if (edad === null) return mostrar('Cancelado');
      if (edad >= 1 && edad <= 150) mostrar(edad + ' es una edad válida');
      else mostrar(edad + ' está fuera del rango de 1 a 150');
    });
    </script>
    </body>
    </html>





### 3. Pide una hora entera entre 0 y 23 y muestra «Buenos días» si es de 0 a 12 o «Buenas tardes» en otro caso, usando el operador ternario `?`. Comprueba que es un número válido.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Saludo según la hora</title>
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
    <h1>Saludo</h1><button id='go'>Empezar</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    // Pide un número con prompt hasta que sea válido. Devuelve null si se cancela
    function pedirNumero(mensaje) {
      while (true) {
        const entrada = prompt(mensaje);
        if (entrada === null) return null;
        const n = Number(entrada.replace(',', '.'));
        if (entrada.trim() !== '' && !Number.isNaN(n)) return n;
        alert('"' + entrada + '" no es un número. Inténtalo de nuevo.');
      }
    }

    document.getElementById('go').addEventListener('click', () => {
      const hora = pedirNumero('Hora (0 a 23)');
      if (hora === null) return mostrar('Cancelado');
      if (!Number.isInteger(hora) || hora < 0 || hora > 23) return mostrar(hora + ' no es una hora entre 0 y 23');
      // condición ? valor si se cumple : valor si no
      mostrar(hora + ' h → ' + (hora <= 12 ? 'Buenos días' : 'Buenas tardes'));
    });
    </script>
    </body>
    </html>





### 4. Pide notas numéricas y muestra cada una en texto (muy deficiente, insuficiente, suficiente, bien, notable o sobresaliente) hasta que el usuario decida parar. Comprueba que son números.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Nota en texto</title>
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
    <h1>Calificaciones</h1><button id='go'>Empezar</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    // Pide un número con prompt hasta que sea válido. Devuelve null si se cancela
    function pedirNumero(mensaje) {
      while (true) {
        const entrada = prompt(mensaje);
        if (entrada === null) return null;
        const n = Number(entrada.replace(',', '.'));
        if (entrada.trim() !== '' && !Number.isNaN(n)) return n;
        alert('"' + entrada + '" no es un número. Inténtalo de nuevo.');
      }
    }

    function notaEnTexto(nota) {
      if (nota < 0 || nota > 10) return 'fuera de rango';
      if (nota < 3) return 'muy deficiente';
      if (nota < 5) return 'insuficiente';
      if (nota < 6) return 'suficiente';
      if (nota < 7) return 'bien';
      if (nota < 9) return 'notable';
      return 'sobresaliente';
    }

    document.getElementById('go').addEventListener('click', () => {
      do {
        const nota = pedirNumero('Nota de 0 a 10');
        if (nota === null) break;
        mostrar(nota + ' → ' + notaEnTexto(nota));
      } while (confirm('¿Otra nota?'));
      mostrar('Fin');
    });
    </script>
    </body>
    </html>





### 5. Pide un número del 1 al 10 y muestra su tabla de multiplicar dos veces: del 1 al 10 con `while` y del 10 al 1 con `for`. Repite hasta que el usuario quiera parar.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Tabla de multiplicar con while y for</title>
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
    <h1>Tablas</h1><button id='go'>Empezar</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    // Pide un número con prompt hasta que sea válido. Devuelve null si se cancela
    function pedirNumero(mensaje) {
      while (true) {
        const entrada = prompt(mensaje);
        if (entrada === null) return null;
        const n = Number(entrada.replace(',', '.'));
        if (entrada.trim() !== '' && !Number.isNaN(n)) return n;
        alert('"' + entrada + '" no es un número. Inténtalo de nuevo.');
      }
    }

    document.getElementById('go').addEventListener('click', () => {
      do {
        const n = pedirNumero('Número del 1 al 10');
        if (n === null) break;
        if (n < 1 || n > 10) { mostrar(n + ' no está entre 1 y 10'); continue; }
        mostrar('— Tabla del ' + n + ' (while) —');
        let i = 1;
        while (i <= 10) { mostrar(n + ' x ' + i + ' = ' + n * i); i++; }
        mostrar('— Tabla del ' + n + ' al revés (for) —');
        for (let j = 10; j >= 1; j--) mostrar(n + ' x ' + j + ' = ' + n * j);
      } while (confirm('¿Otra tabla?'));
    });
    </script>
    </body>
    </html>





### 6. Pide textos hasta que el usuario pulse Cancelar y muéstralos todos unidos con un guion: «jose» y «luis» darían «jose-luis».

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Unir textos con guiones</title>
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
    <h1>Unir textos</h1><button id='go'>Empezar</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    document.getElementById('go').addEventListener('click', () => {
      let resultado = '';
      let texto = prompt('Escribe un texto (Cancelar para terminar)');
      while (texto !== null) {
        resultado += (resultado === '' ? '' : '-') + texto;   // el guion solo va entre textos
        texto = prompt('Otro texto (Cancelar para terminar)');
      }
      mostrar(resultado === '' ? 'No has escrito nada' : resultado);
    });
    </script>
    </body>
    </html>





### 7. Pide números hasta que el usuario pulse Cancelar, avisando si algo no es un número, y al terminar muestra la suma total.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Sumar hasta cancelar</title>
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
    <h1>Suma</h1><button id='go'>Empezar</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    document.getElementById('go').addEventListener('click', () => {
      let suma = 0, cantidad = 0;
      let entrada = prompt('Número (Cancelar para terminar)');
      while (entrada !== null) {
        const n = Number(entrada.replace(',', '.'));
        if (entrada.trim() === '' || Number.isNaN(n)) {
          alert('"' + entrada + '" no es un número');
        } else {
          suma += n;
          cantidad++;
        }
        entrada = prompt('Número (Cancelar para terminar)');
      }
      mostrar('Has sumado ' + cantidad + ' números. Total: ' + suma);
    });
    </script>
    </body>
    </html>





### 8. Calcula la letra de un DNI: comprueba que el número está entre 0 y 99.999.999, divide entre 23 y usa el resto como posición en la secuencia TRWAGMYFPDXBNJZSQVHLCKE. Repite hasta que el usuario quiera parar.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Letra del NIF</title>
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
    <h1>Letra del NIF</h1><button id='go'>Empezar</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    // Pide un número con prompt hasta que sea válido. Devuelve null si se cancela
    function pedirNumero(mensaje) {
      while (true) {
        const entrada = prompt(mensaje);
        if (entrada === null) return null;
        const n = Number(entrada.replace(',', '.'));
        if (entrada.trim() !== '' && !Number.isNaN(n)) return n;
        alert('"' + entrada + '" no es un número. Inténtalo de nuevo.');
      }
    }

    const LETRAS = 'TRWAGMYFPDXBNJZSQVHLCKE';

    document.getElementById('go').addEventListener('click', () => {
      do {
        const numero = pedirNumero('Número de DNI, sin letra');
        if (numero === null) break;
        if (!Number.isInteger(numero) || numero < 0 || numero > 99999999) {
          mostrar(numero + ' no es un número de DNI válido');
        } else {
          mostrar(String(numero).padStart(8, '0') + '-' + LETRAS.charAt(numero % 23));
        }
      } while (confirm('¿Calcular otra letra?'));
    });
    </script>
    </body>
    </html>





### 9. Escribe una pirámide de números del 1 al 30 en la que cada fila repite su número tantas veces como su valor (1, 22, 333…).

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Pirámide del 1 al 30</title>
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
    <h1>Pirámide</h1>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    for (let fila = 1; fila <= 30; fila++) {
      let linea = '';
      for (let veces = 0; veces < fila; veces++) linea += fila;
      mostrar(linea);
    }
    </script>
    </body>
    </html>





### 10. Modifica la pirámide anterior para que el usuario elija hasta qué número llega, con un máximo de 50.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Pirámide hasta un número</title>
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
    <h1>Pirámide</h1>
    <label>Hasta <input id="n" type="number" min="1" max="50" value="12"></label> <button id="go">Dibujar</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    document.getElementById('go').addEventListener('click', () => {
      limpiar();
      const n = Number(document.getElementById('n').value);
      if (!Number.isInteger(n) || n < 1 || n > 50) return mostrar('Elige un número entero del 1 al 50');
      for (let fila = 1; fila <= n; fila++) mostrar(String(fila).repeat(fila));
    });
    </script>
    </body>
    </html>





### 11. Escribe la pirámide al revés: empieza por la fila del número que elija el usuario y termina en la del 1.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Pirámide inversa</title>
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
    <h1>Pirámide inversa</h1>
    <label>Desde <input id="n" type="number" min="1" max="50" value="12"></label> <button id="go">Dibujar</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    document.getElementById('go').addEventListener('click', () => {
      limpiar();
      const n = Number(document.getElementById('n').value);
      if (!Number.isInteger(n) || n < 1 || n > 50) return mostrar('Elige un número entero del 1 al 50');
      for (let fila = n; fila >= 1; fila--) mostrar(String(fila).repeat(fila));
    });
    </script>
    </body>
    </html>





### 12. Escribe una pirámide en la que cada fila cuenta desde 1 hasta su número (1, 12, 123…), hasta el número que elija el usuario (máximo 50).

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Pirámide de secuencias</title>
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
    <h1>Pirámide de secuencias</h1>
    <label>Hasta <input id="n" type="number" min="1" max="50" value="9"></label> <button id="go">Dibujar</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    document.getElementById('go').addEventListener('click', () => {
      limpiar();
      const n = Number(document.getElementById('n').value);
      if (!Number.isInteger(n) || n < 1 || n > 50) return mostrar('Elige un número entero del 1 al 50');
      for (let fila = 1; fila <= n; fila++) {
        let linea = '';
        for (let k = 1; k <= fila; k++) linea += k + ' ';
        mostrar(linea.trim());
      }
    });
    </script>
    </body>
    </html>





### 13. Escribe los números del 1 al 500 indicando cuáles son múltiplos de 4 y cuáles de 9, y dibuja una línea separadora cada 5 números.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Múltiplos de 4 y de 9</title>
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
    <h1>Del 1 al 500</h1>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    for (let n = 1; n <= 500; n++) {
      const marcas = [];
      if (n % 4 === 0) marcas.push('múltiplo de 4');
      if (n % 9 === 0) marcas.push('múltiplo de 9');
      mostrar(n + (marcas.length ? '  (' + marcas.join(' y ') + ')' : ''));
      if (n % 5 === 0) mostrar('-----------------------');
    }
    </script>
    </body>
    </html>





### 14. Pide un número de filas y de columnas y dibuja una tabla con números consecutivos en orden descendente: una tabla de 7 × 5 irá del 35 al 1.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Tabla con números descendentes</title>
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
    <h1>Tabla descendente</h1>
    <label>Filas <input id="f" type="number" min="1" max="30" value="7"></label>
    <label>Columnas <input id="c" type="number" min="1" max="30" value="5"></label>
    <button id="go">Dibujar</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    document.getElementById('go').addEventListener('click', () => {
      const filas = Number(document.getElementById('f').value);
      const columnas = Number(document.getElementById('c').value);
      let numero = filas * columnas;              // empezamos por el mayor
      const tabla = document.createElement('table');
      for (let i = 0; i < filas; i++) {
        const tr = tabla.insertRow();
        for (let j = 0; j < columnas; j++) tr.insertCell().textContent = numero--;
      }
      document.getElementById('zona').replaceChildren(tabla);
    });
    </script>
    </body>
    </html>





### 15. Pide filas, columnas y un modelo de tabla: 1, filas impares de otro color; 2, tablero de ajedrez; 3 y 4, como el 1 y el 2 pero con un encabezado que escribe el usuario.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Modelos de tabla</title>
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
    <h1>Modelos de tabla</h1>
    <label>Filas <input id="f" type="number" min="1" max="20" value="6"></label>
    <label>Columnas <input id="c" type="number" min="1" max="20" value="6"></label>
    <label>Modelo <select id="m">
      <option value="1">1. Filas impares</option><option value="2">2. Ajedrez</option>
      <option value="3">3. Filas impares con encabezado</option><option value="4">4. Ajedrez con encabezado</option>
    </select></label>
    <label>Encabezado <input id="t" value="Mi tabla"></label>
    <button id="go">Dibujar</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    document.getElementById('go').addEventListener('click', () => {
      const filas = Number(document.getElementById('f').value);
      const columnas = Number(document.getElementById('c').value);
      const modelo = Number(document.getElementById('m').value);
      const ajedrez = modelo === 2 || modelo === 4;
      const tabla = document.createElement('table');

      if (modelo >= 3) {
        // caption es el título propio de una tabla
        tabla.createCaption().textContent = document.getElementById('t').value;
      }
      for (let i = 0; i < filas; i++) {
        const tr = tabla.insertRow();
        for (let j = 0; j < columnas; j++) {
          const td = tr.insertCell();
          td.textContent = (i + 1) + '-' + (j + 1);
          const oscura = ajedrez ? (i + j) % 2 === 1 : i % 2 === 0;
          if (oscura) td.style.background = ajedrez ? '#334155' : '#dbeafe';
          if (oscura && ajedrez) td.style.color = '#fff';
        }
      }
      document.getElementById('zona').replaceChildren(tabla);
    });
    </script>
    </body>
    </html>





### 16. Juego de adivinar un número del 1 al 1000 en dos versiones: en la primera el programa adivina el número que piensa el usuario preguntando si es mayor o menor; en la segunda el usuario adivina el del programa. Se puede abandonar en cualquier momento.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Adivinar un número</title>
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
    <h1>Adivina el número</h1>
    <button id="v1">Versión 1: adivina el ordenador</button>
    <button id="v2">Versión 2: adivinas tú</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    // Versión 1: búsqueda binaria. Cada pregunta descarta la mitad de los números posibles,
    // así que en 10 intentos como máximo encuentra cualquier número del 1 al 1000
    document.getElementById('v1').addEventListener('click', () => {
      limpiar();
      alert('Piensa un número del 1 al 1000');
      let min = 1, max = 1000, intentos = 0;
      while (min <= max) {
        const propuesta = Math.floor((min + max) / 2);
        intentos++;
        const r = prompt('¿Es el ' + propuesta + '? Escribe "=" si acierto, "+" si es mayor o "-" si es menor');
        if (r === null) return mostrar('Juego cancelado');
        if (r.trim() === '=') return mostrar('¡Lo he adivinado en ' + intentos + ' intentos! Era el ' + propuesta);
        if (r.trim() === '+') min = propuesta + 1;
        else if (r.trim() === '-') max = propuesta - 1;
        else { intentos--; alert('Responde con =, + o -'); }
      }
      mostrar('Las respuestas no cuadran: ningún número cumple todas las pistas');
    });

    // Versión 2: el ordenador piensa y el usuario adivina
    document.getElementById('v2').addEventListener('click', () => {
      limpiar();
      const secreto = Math.floor(Math.random() * 1000) + 1;
      let intentos = 0;
      while (true) {
        const entrada = prompt('Adivina el número del 1 al 1000');
        if (entrada === null) return mostrar('Juego cancelado. Era el ' + secreto);
        const n = Number(entrada);
        if (!Number.isInteger(n)) { alert('Escribe un número entero'); continue; }
        intentos++;
        if (n === secreto) return mostrar('¡Acertaste en ' + intentos + ' intentos!');
        alert(n < secreto ? 'Mi número es mayor' : 'Mi número es menor');
      }
    });
    </script>
    </body>
    </html>



Para practicar con corrección automática, prueba los [retos de JavaScript de easycode](https://easycode.es/retos.html).
