> Versión web con la teoría y el resto de la materia: [https://daw.easycode.es/ejerciciosdwesnode.php](https://daw.easycode.es/ejerciciosdwesnode.php)

# Ejercicios de Node.js y Express resueltos

Diez ejercicios originales de servidor con JavaScript, de un servidor con el módulo `http` a una API REST con Express. Cada solución es un `servidor.js` completo: ejecútalo con `node servidor.js` y pruébalo con las órdenes `curl` que aparecen debajo, o desde el navegador en las peticiones GET. El resultado mostrado es el de ejecutarlos de verdad con Node 22 y Express 4; entre corchetes va el código de estado HTTP de la respuesta.

Los ejercicios 1 a 4 no necesitan nada más que Node. Del 5 en adelante, instala Express en la carpeta del proyecto con `npm install express`. La teoría está en los apuntes de [Node.js: servidor web, rutas y JSON](apuntesdwesnode.php).

## Ejercicio 1. Un servidor web con el módulo http

Sin instalar nada, crea con el módulo `http` de Node un servidor en el puerto 3000 que responda en `/` con un saludo en HTML, en `/hora` con la hora del servidor en texto plano y en cualquier otra ruta con un error 404.

    const http = require('node:http');

    const servidor = http.createServer((req, res) => {
      if (req.method === 'GET' && req.url === '/') {
        res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' });
        res.end('<h1>Hola desde Node.js</h1>');
      } else if (req.method === 'GET' && req.url === '/hora') {
        const ahora = new Date();
        res.writeHead(200, { 'Content-Type': 'text/plain; charset=utf-8' });
        res.end(`Son las ${ahora.getHours()}:${String(ahora.getMinutes()).padStart(2, '0')}`);
      } else {
        res.writeHead(404, { 'Content-Type': 'text/plain; charset=utf-8' });
        res.end('Página no encontrada');
      }
    });

    servidor.listen(3000, () => console.log('Escuchando en http://localhost:3000'));

**Pruebas:**

    $ curl -s localhost:3000/
    <h1>Hola desde Node.js</h1>
    $ curl -s -o /dev/null localhost:3000/hora
    200 text/plain; charset=utf-8
    $ curl -s localhost:3000/otra
    Página no encontrada  [404]

## Ejercicio 2. Leer parámetros de la URL

Haz que `GET /saludo?nombre=Ana&idioma=en` responda «Hello, Ana!» o «¡Hola, Ana!» según el idioma, con «invitado» como nombre por defecto. Usa la clase `URL`, que ya trae Node, para leer los parámetros.

    const http = require('node:http');

    const saludos = { es: (n) => `¡Hola, ${n}!`, en: (n) => `Hello, ${n}!`, gl: (n) => `Ola, ${n}!` };

    http.createServer((req, res) => {
      const url = new URL(req.url, `http://${req.headers.host}`);
      if (url.pathname !== '/saludo') {
        res.writeHead(404).end();
        return;
      }
      const nombre = url.searchParams.get('nombre')?.trim() || 'invitado';
      const idioma = url.searchParams.get('idioma') ?? 'es';
      const saludar = saludos[idioma] ?? saludos.es;     // idioma desconocido: español
      res.writeHead(200, { 'Content-Type': 'text/plain; charset=utf-8' });
      res.end(saludar(nombre));
    }).listen(3000);

**Pruebas:**

    $ curl -s 'localhost:3000/saludo?nombre=Ana&idioma=en'
    Hello, Ana!
    $ curl -s 'localhost:3000/saludo?nombre=Brais&idioma=gl'
    Ola, Brais!
    $ curl -s 'localhost:3000/saludo'
    ¡Hola, invitado!
    $ curl -s 'localhost:3000/saludo?nombre=Luc%C3%ADa&idioma=fr'
    ¡Hola, Lucía!

## Ejercicio 3. Devolver JSON y filtrar

Crea una pequeña API con `http`: `GET /api/libros` devuelve en JSON la lista de libros, y acepta un filtro opcional `?max=` con el precio máximo. Si `max` no es un número, responde 400 con un mensaje de error en JSON.

    const http = require('node:http');

    const libros = [
      { id: 1, titulo: 'Aprende JavaScript', precio: 24.9 },
      { id: 2, titulo: 'Node.js práctico', precio: 31.5 },
      { id: 3, titulo: 'Git para principiantes', precio: 12 },
    ];

    function enviarJSON(res, codigo, datos) {
      res.writeHead(codigo, { 'Content-Type': 'application/json; charset=utf-8' });
      res.end(JSON.stringify(datos));
    }

    http.createServer((req, res) => {
      const url = new URL(req.url, 'http://localhost');
      if (req.method !== 'GET' || url.pathname !== '/api/libros') return enviarJSON(res, 404, { error: 'No existe' });

      const max = url.searchParams.get('max');
      if (max === null) return enviarJSON(res, 200, libros);

      const limite = Number(max);
      if (Number.isNaN(limite)) return enviarJSON(res, 400, { error: 'max debe ser un número' });
      enviarJSON(res, 200, libros.filter((l) => l.precio <= limite));
    }).listen(3000);

**Pruebas:**

    $ curl -s localhost:3000/api/libros
    [{"id":1,"titulo":"Aprende JavaScript","precio":24.9},{"id":2,"titulo":"Node.js práctico","precio":31.5},{"id":3,"titulo":"Git para principiantes","precio":12}]
    $ curl -s 'localhost:3000/api/libros?max=25'
    [{"id":1,"titulo":"Aprende JavaScript","precio":24.9},{"id":3,"titulo":"Git para principiantes","precio":12}]
    $ curl -s 'localhost:3000/api/libros?max=barato'
    {"error":"max debe ser un número"}  [400]

## Ejercicio 4. Recibir datos por POST

Programa `POST /api/contacto`, que recibe un JSON con `nombre` y `email`. El cuerpo llega por trozos: júntalos, conviértelos a objeto y valida los datos. Responde 201 si todo está bien, 400 si falta algo o el email no es válido, y 400 también si el cuerpo no es JSON.

    const http = require('node:http');

    function leerCuerpo(req) {
      return new Promise((resolve, reject) => {
        const trozos = [];
        req.on('data', (t) => trozos.push(t));
        req.on('end', () => resolve(Buffer.concat(trozos).toString('utf8')));
        req.on('error', reject);
      });
    }

    function responder(res, codigo, datos) {
      res.writeHead(codigo, { 'Content-Type': 'application/json; charset=utf-8' });
      res.end(JSON.stringify(datos));
    }

    http.createServer(async (req, res) => {
      if (req.method !== 'POST' || req.url !== '/api/contacto') return responder(res, 404, { error: 'No existe' });

      let datos;
      try {
        datos = JSON.parse(await leerCuerpo(req));
      } catch {
        return responder(res, 400, { error: 'El cuerpo debe ser JSON' });
      }

      const errores = [];
      if (!datos.nombre?.trim()) errores.push('Falta el nombre');
      if (!/^[^@\s]+@[^@\s]+\.[a-z]{2,}$/i.test(datos.email ?? '')) errores.push('Email no válido');
      if (errores.length) return responder(res, 400, { errores });

      responder(res, 201, { mensaje: `Gracias, ${datos.nombre.trim()}. Te escribiremos a ${datos.email}` });
    }).listen(3000);

**Pruebas:**

    $ curl -s -X POST localhost:3000/api/contacto -H 'Content-Type: application/json' -d '{"nombre":"Ana","email":"ana@correo.es"}'
    {"mensaje":"Gracias, Ana. Te escribiremos a ana@correo.es"}  [201]
    $ curl -s -X POST localhost:3000/api/contacto -H 'Content-Type: application/json' -d '{"email":"ana@correo"}'
    {"errores":["Falta el nombre","Email no válido"]}  [400]
    $ curl -s -X POST localhost:3000/api/contacto -d 'nombre=Ana'
    {"error":"El cuerpo debe ser JSON"}  [400]

## Ejercicio 5. Rutas con parámetros en Express

Instala Express (`npm install express`) y crea `GET /usuarios/:id`, que busca un usuario por su id en un array. El id de la ruta llega como texto: conviértelo a número y responde 400 si no lo es y 404 si no existe.

    const express = require('express');
    const app = express();

    const usuarios = [
      { id: 1, nombre: 'Marta', rol: 'admin' },
      { id: 2, nombre: 'Iván', rol: 'editor' },
    ];

    app.get('/usuarios/:id', (req, res) => {
      const id = Number(req.params.id);             // req.params.id es un string
      if (!Number.isInteger(id)) return res.status(400).json({ error: 'El id debe ser un número entero' });

      const usuario = usuarios.find((u) => u.id === id);
      if (!usuario) return res.status(404).json({ error: `No existe el usuario ${id}` });
      res.json(usuario);
    });

    app.listen(3000);

**Pruebas:**

    $ curl -s localhost:3000/usuarios/2
    {"id":2,"nombre":"Iván","rol":"editor"}
    $ curl -s localhost:3000/usuarios/9
    {"error":"No existe el usuario 9"}  [404]
    $ curl -s localhost:3000/usuarios/dos
    {"error":"El id debe ser un número entero"}  [400]

## Ejercicio 6. Middlewares: registro de peticiones y una ruta protegida

Escribe dos middlewares para Express: uno que anote en consola el método, la ruta, el código de respuesta y lo que ha tardado cada petición, y otro que solo deje pasar a `/admin` las peticiones con la cabecera `Authorization: Bearer 1234` (en una app real el token se comprobaría de verdad).

    const express = require('express');
    const app = express();

    // 1. Registro: se ejecuta en todas las peticiones
    app.use((req, res, next) => {
      const inicio = Date.now();
      res.on('finish', () => {                     // cuando la respuesta ya se ha enviado
        console.log(`${req.method} ${req.originalUrl} -> ${res.statusCode} (${Date.now() - inicio} ms)`);
      });
      next();
    });

    // 2. Autenticación: solo para las rutas que lo usen
    function soloConToken(req, res, next) {
      if (req.get('Authorization') === 'Bearer 1234') return next();
      res.status(401).json({ error: 'Necesitas iniciar sesión' });
    }

    app.get('/', (req, res) => res.send('Portada pública'));
    app.get('/admin', soloConToken, (req, res) => res.send('Panel de administración'));

    app.listen(3000);

**Pruebas:**

    $ curl -s localhost:3000/
    Portada pública
    $ curl -s localhost:3000/admin
    {"error":"Necesitas iniciar sesión"}  [401]
    $ curl -s -H 'Authorization: Bearer 1234' localhost:3000/admin
    Panel de administración
    --- Consola del servidor:
    GET / -> 200 (… ms)
    GET /admin -> 401 (… ms)
    GET /admin -> 200 (… ms)

## Ejercicio 7. Una API REST completa (CRUD)

Con Express, haz una API para una lista de tareas en memoria: `GET /api/tareas`, `POST /api/tareas`, `PUT /api/tareas/:id` y `DELETE /api/tareas/:id`. Usa los códigos de estado correctos: 201 al crear, 204 al borrar, 400 si falta el título y 404 si la tarea no existe.

    const express = require('express');
    const app = express();
    app.use(express.json());                        // convierte el cuerpo JSON en req.body

    let tareas = [{ id: 1, titulo: 'Preparar el examen', hecha: false }];
    let siguienteId = 2;

    const buscar = (req) => tareas.find((t) => t.id === Number(req.params.id));

    app.get('/api/tareas', (req, res) => res.json(tareas));

    app.post('/api/tareas', (req, res) => {
      const titulo = req.body.titulo?.trim();
      if (!titulo) return res.status(400).json({ error: 'El título es obligatorio' });
      const tarea = { id: siguienteId++, titulo, hecha: false };
      tareas.push(tarea);
      res.status(201).location(`/api/tareas/${tarea.id}`).json(tarea);
    });

    app.put('/api/tareas/:id', (req, res) => {
      const tarea = buscar(req);
      if (!tarea) return res.status(404).json({ error: 'No existe' });
      if (req.body.titulo !== undefined) tarea.titulo = String(req.body.titulo).trim();
      if (req.body.hecha !== undefined) tarea.hecha = Boolean(req.body.hecha);
      res.json(tarea);
    });

    app.delete('/api/tareas/:id', (req, res) => {
      const tarea = buscar(req);
      if (!tarea) return res.status(404).json({ error: 'No existe' });
      tareas = tareas.filter((t) => t !== tarea);
      res.status(204).end();
    });

    app.listen(3000);

**Pruebas:**

    $ curl -s -X POST localhost:3000/api/tareas -H 'Content-Type: application/json' -d '{"titulo":"Entregar la práctica"}'
    {"id":2,"titulo":"Entregar la práctica","hecha":false}  [201]
    $ curl -s -X PUT localhost:3000/api/tareas/1 -H 'Content-Type: application/json' -d '{"hecha":true}'
    {"id":1,"titulo":"Preparar el examen","hecha":true}
    $ curl -s -X DELETE localhost:3000/api/tareas/2
    [204]
    $ curl -s -X DELETE localhost:3000/api/tareas/2
    {"error":"No existe"}  [404]
    $ curl -s -X POST localhost:3000/api/tareas -H 'Content-Type: application/json' -d '{}'
    {"error":"El título es obligatorio"}  [400]
    $ curl -s localhost:3000/api/tareas
    [{"id":1,"titulo":"Preparar el examen","hecha":true}]

## Ejercicio 8. Generar HTML sin abrir la puerta a XSS

Monta con Express una página de comentarios que muestre en una lista los comentarios recibidos por `?texto=`. Si metes el texto en el HTML tal cual, un comentario como `<script>` se ejecutaría en el navegador de quien visite la página (XSS). Escapa los caracteres especiales para que se vea como texto.

    const express = require('express');
    const app = express();

    const comentarios = ['¡Muy buen tutorial!'];

    function escaparHTML(texto) {
      return String(texto)
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#39;');
    }

    app.get('/comentarios', (req, res) => {
      if (req.query.texto) comentarios.push(req.query.texto);
      const lista = comentarios.map((c) => `<li>${escaparHTML(c)}</li>`).join('');   // sin escaparHTML habría XSS
      res.send(`<!DOCTYPE html><title>Comentarios</title><ul>${lista}</ul>`);
    });

    app.listen(3000);

**Pruebas:**

    $ curl -s -G localhost:3000/comentarios --data-urlencode 'texto=<script>alert(1)</script>'
    <ul><li>¡Muy buen tutorial!</li><li>&lt;script&gt;alert(1)&lt;/script&gt;</li></ul>

## Ejercicio 9. Guardar datos en un fichero JSON

Sin base de datos, guarda las visitas de cada página en `visitas.json`. Cada petición a `/visita/:pagina` suma una al contador de esa página y lo devuelve. Usa `fs/promises` y crea el fichero si no existe.

    const express = require('express');
    const fs = require('node:fs/promises');
    const app = express();

    const FICHERO = 'visitas.json';

    async function leer() {
      try {
        return JSON.parse(await fs.readFile(FICHERO, 'utf8'));
      } catch (err) {
        if (err.code === 'ENOENT') return {};      // primera vez: el fichero aún no existe
        throw err;
      }
    }

    app.get('/visita/:pagina', async (req, res, next) => {
      try {
        const visitas = await leer();
        visitas[req.params.pagina] = (visitas[req.params.pagina] ?? 0) + 1;
        await fs.writeFile(FICHERO, JSON.stringify(visitas, null, 2));
        res.json({ pagina: req.params.pagina, visitas: visitas[req.params.pagina] });
      } catch (err) {
        next(err);                                  // lo gestiona Express (ejercicio 10)
      }
    });

    app.listen(3000);

**Pruebas:**

    $ rm -f visitas.json; for p in inicio inicio blog inicio; do curl -s localhost:3000/visita/$p; echo; done
    {"pagina":"inicio","visitas":1}
    {"pagina":"inicio","visitas":2}
    {"pagina":"blog","visitas":1}
    {"pagina":"inicio","visitas":3}
    --- visitas.json:
    {
      "inicio": 3,
      "blog": 1
    }

## Ejercicio 10. Gestionar errores en un solo sitio

Añade a una API de Express un middleware de errores (con cuatro parámetros) que capture cualquier error, lo anote en consola y responda siempre en JSON: con su código si es un error previsto (por ejemplo, un 422) y con un 500 genérico si no, sin mostrar detalles internos al cliente. Añade también una respuesta 404 para las rutas que no existen.

    const express = require('express');
    const app = express();
    app.use(express.json());

    class ErrorHttp extends Error {
      constructor(estado, mensaje) { super(mensaje); this.estado = estado; }
    }

    app.post('/api/pedidos', (req, res) => {
      const { unidades } = req.body;
      if (!Number.isInteger(unidades) || unidades < 1) throw new ErrorHttp(422, 'Las unidades deben ser un entero mayor que 0');
      res.status(201).json({ pedido: 'creado', unidades });
    });

    app.get('/api/fallo', () => {
      JSON.parse('esto no es JSON');                // un error inesperado
    });

    app.use((req, res) => res.status(404).json({ error: 'Ruta no encontrada' }));

    app.use((err, req, res, next) => {              // los 4 parámetros lo marcan como manejador de errores
      console.error(`Error en ${req.method} ${req.originalUrl}: ${err.message}`);
      const estado = err.estado ?? 500;
      res.status(estado).json({ error: estado === 500 ? 'Error interno del servidor' : err.message });
    });

    app.listen(3000);

**Pruebas:**

    $ curl -s -X POST localhost:3000/api/pedidos -H 'Content-Type: application/json' -d '{"unidades":0}'
    {"error":"Las unidades deben ser un entero mayor que 0"}  [422]
    $ curl -s localhost:3000/api/fallo
    {"error":"Error interno del servidor"}  [500]
    $ curl -s localhost:3000/api/nada
    {"error":"Ruta no encontrada"}  [404]
    --- Consola del servidor:
    Error en POST /api/pedidos: Las unidades deben ser un entero mayor que 0
    Error en GET /api/fallo: Unexpected token 'e', "esto no es JSON" is not valid JSON

Si prefieres PHP en el servidor, tienes los [ejercicios resueltos de PHP](ejerciciosdwesphp.php). Para el lado del cliente, los [ejercicios del DOM](ejerciciosdwecud6.php) te enseñan a consumir estas APIs con `fetch`.
